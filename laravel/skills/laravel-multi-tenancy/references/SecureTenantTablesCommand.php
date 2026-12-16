<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Central\Tenancy\SecureTenantTablesAction;
use Illuminate\Console\Command;

/**
 * Takes the package's name, so `tenants:rls` run by hand secures the tables as migrations do.
 */
class SecureTenantTablesCommand extends Command
{
    protected $signature = 'tenants:rls';

    protected $description = 'Write the row-level security policies of the tenant tables, and grant the role only those tables';

    public function handle(SecureTenantTablesAction $secureTenantTablesAction): int
    {
        $secureTenantTablesAction();

        $this->components->info('The tenant tables are secured.');

        return self::SUCCESS;
    }
}
