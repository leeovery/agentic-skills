<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;

trait RefreshDatabaseWithTenancy
{
    use RefreshDatabase {
        RefreshDatabase::beginDatabaseTransaction as beginTransactionsOnConnections;
    }

    public function beginDatabaseTransaction(): void
    {
        // Before any transaction opens, so the testing tenant's row commits and outlives the test.
        if ($this->runsInTenant()) {
            tenancy()->initialize($this->testingTenant());
        }

        $this->beginTransactionsOnConnections();
    }

    // Read again at teardown: a test that ended tenancy has already lost the tenant connection.
    protected function connectionsToTransact(): array
    {
        $central = config('tenancy.database.central_connection');

        return tenancy()->initialized ? [$central, 'tenant'] : [$central];
    }

    private function testingTenant(): Tenant
    {
        $tenant = Tenant::query()->find('testing');

        if ($tenant) {
            return $tenant;
        }

        $this->dropDatabaseLeftByLastRun();

        return $this->createTenant(['id' => 'testing']);
    }

    // migrate:fresh drops the testing tenant's row, never its database.
    private function dropDatabaseLeftByLastRun(): void
    {
        $this->suffixTenantDatabases();

        $tenant = Tenant::factory()->make(['id' => 'testing']);
        $manager = $tenant->database()->manager();

        if ($manager->databaseExists($tenant->database()->getName())) {
            $manager->deleteDatabase($tenant);
        }
    }
}
