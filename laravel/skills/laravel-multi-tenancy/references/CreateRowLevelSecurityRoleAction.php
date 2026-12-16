<?php

declare(strict_types=1);

namespace App\Actions\Central\Tenancy;

use App\Exceptions\TenancyException;
use Illuminate\Database\Connection;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * A role belongs to the database server, not to one database, so it is made before anything runs in parallel, which
 * would race to make it. Each database's migrations then grant it that database's tables.
 */
class CreateRowLevelSecurityRoleAction
{
    /**
     * Whether the role was made, rather than found.
     */
    public function __invoke(): bool
    {
        $username = config('tenancy.rls.user.username');
        $password = config('tenancy.rls.user.password');

        $this->guard($username, $password);

        if ($this->exists($username)) {
            throw_if($this->getsAroundRowLevelSecurity($username), TenancyException::cannotUseRoleThatGetsAroundRowLevelSecurity($username));

            return false;
        }

        $connection = $this->central();
        $connection->statement("CREATE ROLE \"{$username}\" LOGIN NOSUPERUSER NOBYPASSRLS PASSWORD {$connection->getPdo()->quote($password)}");

        return true;
    }

    // The name goes into SQL unbound: CREATE ROLE takes no parameters.
    private function guard(mixed $username, mixed $password): void
    {
        throw_unless(
            is_string($username) && preg_match('/^[a-z_][a-z0-9_]*$/', $username) === 1 && filled($password),
            TenancyException::cannotCreateRoleWithoutCredentials(),
        );
    }

    private function exists(string $username): bool
    {
        return $this->central()->table('pg_roles')->where('rolname', $username)->exists();
    }

    /**
     * Each of these reads every tenant's rows, or can come to: a superuser; a role let past row-level security; one that
     * replicates, which streams every row; one that makes roles, which can grant itself others; a member of another
     * role, such as pg_read_all_data or the tables' owner, whose grants it holds; the owner of a relation, which can
     * turn the relation's row-level security off.
     */
    private function getsAroundRowLevelSecurity(string $username): bool
    {
        return $this->central()
            ->table('pg_roles')
            ->where('rolname', $username)
            ->where(fn (Builder $query): Builder => $query
                ->where('rolsuper', true)
                ->orWhere('rolbypassrls', true)
                ->orWhere('rolreplication', true)
                ->orWhere('rolcreaterole', true)
                ->orWhereExists(fn (Builder $memberships): Builder => $memberships->from('pg_auth_members')->whereColumn('member', 'pg_roles.oid'))
                ->orWhereExists(fn (Builder $owned): Builder => $owned->from('pg_class')->whereColumn('relowner', 'pg_roles.oid')))
            ->exists();
    }

    private function central(): Connection
    {
        return DB::connection(config('tenancy.database.central_connection'));
    }
}
