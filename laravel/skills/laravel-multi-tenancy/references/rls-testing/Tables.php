<?php

declare(strict_types=1);

namespace Tests\Concerns;

class Tables
{
    /**
     * The tables that hold no tenant's rows, which the tenant connection may neither read nor write: the app's central
     * tables, then the framework's and its packages'.
     */
    public const array CENTRAL = [
        'tenants',

        'cache',
        'cache_locks',
        'failed_jobs',
        'job_batches',
        'jobs',
        'migrations',
        'password_reset_tokens',
        'sessions',
    ];
}
