<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Actions\Central\Tenancy\CreateRowLevelSecurityRoleAction;
use App\Actions\Central\Tenancy\SecureTenantTablesAction;
use Illuminate\Database\Events\MigrationsEnded;
use Illuminate\Database\Events\MigrationsEvent;
use Illuminate\Database\Events\MigrationsStarted;

/**
 * Laravel fires both events only when a migration runs, rollbacks included.
 */
class SecureTenantTables
{
    public function __construct(
        private readonly CreateRowLevelSecurityRoleAction $createRowLevelSecurityRoleAction,
        private readonly SecureTenantTablesAction $secureTenantTablesAction,
    ) {}

    /**
     * Vetting the role before any migration runs fails the run before anything commits.
     */
    public function handleMigrationsStarted(MigrationsStarted $event): void
    {
        if ($this->pretends($event)) {
            return;
        }

        ($this->createRowLevelSecurityRoleAction)();
    }

    public function handleMigrationsEnded(MigrationsEnded $event): void
    {
        if ($this->pretends($event)) {
            return;
        }

        ($this->secureTenantTablesAction)();
    }

    private function pretends(MigrationsEvent $event): bool
    {
        return ($event->options['pretend'] ?? false) === true;
    }
}
