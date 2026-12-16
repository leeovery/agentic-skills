<?php

declare(strict_types=1);

use App\Models\Tenant;
use Tests\Concerns\EntersTenants;
use Tests\Concerns\RebuildsDatabase;
use Tests\Concerns\RunsInTenant;
use Tests\TestCase;

uses(TestCase::class, RebuildsDatabase::class)->in('Feature', 'Unit', 'Architecture');
uses(EntersTenants::class)->in('Feature/Central/Tenancy');
uses(RunsInTenant::class)->in('Feature/Tenanted', 'Unit/Tenanted');

/**
 * The tenant a tenanted test runs in.
 */
function testTenant(): Tenant
{
    return test()->testTenant();
}

/**
 * Runs the callback inside another tenant, then returns to the test's own. Row-level security checks inserts too, so
 * another tenant's rows are written from inside it.
 *
 * @template TResult
 *
 * @param  Closure(): TResult  $callback
 * @return TResult
 */
function inTenant(Tenant $tenant, Closure $callback): mixed
{
    return tenancy()->run($tenant, $callback);
}
