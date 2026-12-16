<?php

declare(strict_types=1);

namespace App\Actions\Central\Tenancy;

use Illuminate\Database\Connection;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Stancl\Tenancy\RLS\PolicyManagers\RLSPolicyManager;

/**
 * Secures the tenant tables in one transaction, so a run that fails grants nothing. The order matters: the role gets
 * its tables only once every one of them has its policy and forced row-level security.
 */
class SecureTenantTablesAction
{
    private Connection $connection;

    private string $schema;

    private string $role;

    /** @var array<string, string> each tenant table's policy, keyed by the table */
    private array $policies;

    public function __construct(
        private readonly CreateRowLevelSecurityRoleAction $createRowLevelSecurityRoleAction,
    ) {}

    public function __invoke(): void
    {
        $this->connection = DB::connection(config('tenancy.database.central_connection'));

        $this->connection->transaction(function (): void {
            ($this->createRowLevelSecurityRoleAction)();

            $this->schema = $this->connection->scalar('SELECT current_schema()');
            $this->role = $this->wrap(config('tenancy.rls.user.username'));
            $this->policies = $this->policiesOfPresentTables();

            $this->rewritePolicies();
            $this->enableAndForceRowLevelSecurity();
            $this->revokeEverything();
            $this->grantTenantTables();
        });
    }

    /**
     * A rollback can leave a scoped model without its table, which needs no policy and no grant.
     *
     * @return array<string, string>
     */
    private function policiesOfPresentTables(): array
    {
        /** @var RLSPolicyManager $manager */
        $manager = resolve(config('tenancy.rls.manager'));
        $present = $this->connection->getSchemaBuilder()->getTableListing($this->schema, schemaQualified: false);

        return array_intersect_key($manager->generateQueries(), array_flip($present));
    }

    /**
     * Every policy on a tenant table goes, whatever its name, so none edited or added by hand outlives a run. A table
     * that is no longer a tenant table loses its policy and its row-level security: forced and left without a policy,
     * it would refuse its owner, the central connection, every row.
     */
    private function rewritePolicies(): void
    {
        $tables = array_keys($this->policies);

        $this->run($this->connection->table('pg_policies')
            ->selectRaw("format('DROP POLICY %I ON %I', policyname, tablename) AS statement")
            ->whereRaw('schemaname = current_schema()')
            ->where(fn (Builder $query): Builder => $query
                ->whereIn('tablename', $tables)
                ->orWhere('policyname', 'like', '%\_rls\_policy%')));

        $this->run($this->tablesInSchema()
            ->selectRaw("format('ALTER TABLE %I DISABLE ROW LEVEL SECURITY, NO FORCE ROW LEVEL SECURITY', relname) AS statement")
            ->where('relrowsecurity', true)
            ->whereNotIn('relname', $tables)
            ->whereNotExists(fn (Builder $query): Builder => $query->from('pg_policy')->whereColumn('polrelid', 'pg_class.oid')));

        foreach ($this->policies as $policy) {
            $this->connection->statement($policy);
        }
    }

    /**
     * Forced, so the policy binds the table's owner too.
     */
    private function enableAndForceRowLevelSecurity(): void
    {
        $this->run($this->tablesInSchema()
            ->selectRaw("format('ALTER TABLE %I ENABLE ROW LEVEL SECURITY, FORCE ROW LEVEL SECURITY', relname) AS statement")
            ->whereIn('relname', array_keys($this->policies))
            ->where(fn (Builder $query): Builder => $query->where('relrowsecurity', false)->orWhere('relforcerowsecurity', false)));
    }

    /**
     * Every role holds what PUBLIC is granted, so PUBLIC loses it too. TRUNCATE ignores policies and TRIGGER runs code
     * as whoever writes the table, so the role never keeps ALL.
     */
    private function revokeEverything(): void
    {
        $schema = $this->wrap($this->schema);

        $this->connection->statement("REVOKE CREATE ON SCHEMA {$schema} FROM {$this->role}");
        $this->connection->statement("REVOKE ALL ON ALL TABLES IN SCHEMA {$schema} FROM {$this->role}, PUBLIC");
        $this->connection->statement("REVOKE ALL ON ALL SEQUENCES IN SCHEMA {$schema} FROM {$this->role}, PUBLIC");
    }

    private function grantTenantTables(): void
    {
        $this->connection->statement("GRANT CONNECT ON DATABASE {$this->wrap($this->connection->getDatabaseName())} TO {$this->role}");
        $this->connection->statement("GRANT USAGE ON SCHEMA {$this->wrap($this->schema)} TO {$this->role}");

        foreach (array_keys($this->policies) as $table) {
            $this->connection->statement("GRANT SELECT, INSERT, UPDATE, DELETE ON {$this->wrap("{$this->schema}.{$table}")} TO {$this->role}");

            foreach ($this->sequencesOf($table) as $sequence) {
                $this->connection->statement("GRANT USAGE ON SEQUENCE {$this->wrap("{$this->schema}.{$sequence}")} TO {$this->role}");
            }
        }
    }

    /**
     * @return list<string>
     */
    private function sequencesOf(string $table): array
    {
        return $this->connection->table('pg_class as sequence')
            ->join('pg_depend', 'pg_depend.objid', '=', 'sequence.oid')
            ->join('pg_class as owner', 'owner.oid', '=', 'pg_depend.refobjid')
            ->join('pg_namespace', 'pg_namespace.oid', '=', 'owner.relnamespace')
            ->where('sequence.relkind', 'S')
            ->where('owner.relname', $table)
            ->where('pg_namespace.nspname', $this->schema)
            ->pluck('sequence.relname')
            ->all();
    }

    /**
     * Ordinary and partitioned tables: a partitioned tenant table left out would never get its row-level security.
     */
    private function tablesInSchema(): Builder
    {
        return $this->connection->table('pg_class')
            ->whereRaw('relnamespace = current_schema()::regnamespace')
            ->whereIn('relkind', ['r', 'p']);
    }

    private function run(Builder $statements): void
    {
        foreach ($statements->pluck('statement') as $statement) {
            $this->connection->statement($statement);
        }
    }

    private function wrap(string $identifier): string
    {
        return $this->connection->getQueryGrammar()->wrap($identifier);
    }
}
