<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Models\Tenant;

/**
 * Marks the tests that run in a tenant: each gets a fresh one, with tenancy initialised.
 */
trait RunsInTenant
{
    use EntersTenants;

    private Tenant $testTenant;

    public function testTenant(): Tenant
    {
        return $this->testTenant;
    }

    protected function setUpRunsInTenant(): void
    {
        $this->testTenant = Tenant::factory()->create();

        tenancy()->initialize($this->testTenant);
    }
}
