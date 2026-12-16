<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use RuntimeException;
use Stancl\Tenancy\Events\TenancyInitialized;

/**
 * Rebuilds each process's database at its first test of the run: migrated fresh, its row-level security written as the
 * migrations end. A test that enters a tenant commits what it writes and is kept apart by its tenant: row-level
 * security moves tenant queries onto a connection of their own, which can't see rows another connection holds in an
 * open transaction. Every other test runs in a transaction on the central connection, rolled back after it.
 */
trait RebuildsDatabase
{
    use RefreshDatabase {
        RefreshDatabase::beginDatabaseTransaction as beginCentralTransaction;
    }

    public function beginDatabaseTransaction(): void
    {
        if ($this->entersTenants()) {
            return;
        }

        $this->beginCentralTransaction();
        $this->refuseToEnterATenant();
    }

    /**
     * @return list<string>
     */
    protected function connectionsToTransact(): array
    {
        return [config('tenancy.database.central_connection')];
    }

    /**
     * The tenant connection closes with the test, as the central one does.
     */
    protected function tearDownRebuildsDatabase(): void
    {
        tenancy()->end();
    }

    /**
     * The tenant connection can't see the transaction's rows, and waits on them for a foreign key's check, so a test
     * that enters a tenant here fails by name instead of failing on a missing row or hanging.
     */
    private function refuseToEnterATenant(): void
    {
        $entered = false;

        Event::listen(TenancyInitialized::class, function () use (&$entered): void {
            $entered = true;
        });

        $this->beforeApplicationDestroyed(function () use (&$entered): void {
            throw_if($entered, RuntimeException::class, 'This test enters a tenant inside a rolled-back transaction. Move it under Tenanted/ or Feature/Central/Tenancy/.');
        });
    }
}
