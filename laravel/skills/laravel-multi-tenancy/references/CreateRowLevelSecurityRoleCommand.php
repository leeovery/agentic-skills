<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Central\Tenancy\CreateRowLevelSecurityRoleAction;
use Illuminate\Console\Command;

class CreateRowLevelSecurityRoleCommand extends Command
{
    protected $signature = 'tenants:rls-role';

    protected $description = 'Make the row-level security role on the database server, or vet the one there';

    public function handle(CreateRowLevelSecurityRoleAction $createRowLevelSecurityRoleAction): int
    {
        $created = $createRowLevelSecurityRoleAction();

        $this->components->info($created ? 'The row-level security role was made.' : 'The row-level security role exists.');

        return self::SUCCESS;
    }
}
