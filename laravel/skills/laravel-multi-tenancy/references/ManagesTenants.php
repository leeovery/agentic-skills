<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

trait ManagesTenants
{
    /** @var list<Tenant> */
    private array $tenantsCreatedInTest = [];

    public function createTenant(array $attributes = []): Tenant
    {
        $this->suffixTenantDatabases();

        return Tenant::factory()->create($attributes);
    }

    // Each checkout and parallel process has a central database of its own, so each has its own tenant databases.
    // Hashed, because Postgres cuts a longer name to 63 characters without an error.
    protected function suffixTenantDatabases(): void
    {
        $central = DB::connection(config('tenancy.database.central_connection'))->getDatabaseName();

        config(['tenancy.database.suffix' => '_test_'.hash('crc32b', $central)]);
    }

    protected function runsInTenant(): bool
    {
        return false;
    }

    protected function trackTenantsCreatedInTest(): void
    {
        Tenant::created(function (Tenant $tenant): void {
            $this->tenantsCreatedInTest[] = $tenant;
        });
    }

    // Their rows roll back with the test, but their databases were created outside its transaction.
    protected function deleteTenantsCreatedInTest(): void
    {
        foreach ($this->tenantsCreatedInTest as $tenant) {
            $tenant->delete();
        }
    }
}
