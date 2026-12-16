# Testing a single database with row-level security

The harness in [tenancy-testing.md](tenancy-testing.md) can't work here. It wraps each connection in a transaction and rolls it back after the test, but once tenancy is initialised `PostgresRLSBootstrapper` moves the app onto the `tenant` connection, signed in as the row-level security role. That connection can't see rows the central connection wrote inside its open transaction, and a foreign key check from one to the other waits on them. So tenanted tests commit what they write, and are kept apart by their tenants instead.

The `Tenanted/` folders and the `RunsInTenant` marker stay, and a tenanted test still reads like any other: it never creates the tenant, and its requests carry the tenant through the `json()` override.

- **A fresh tenant per tenanted test.** Before each test under `Tenanted/`, `RunsInTenant` creates a tenant through its factory and initialises tenancy for it. The test reaches it through the `testTenant()` helper and never makes it itself. Nothing is rolled back; the next test has a tenant of its own, so it can't see this one's rows.
- **Another tenant's rows are made inside it.** Row-level security checks inserts too, so a factory run from the test's tenant can't write a row for another. `inTenant($other, fn () => …)` enters the other tenant, runs the callback and returns to the test's own.
- **Each process's database is rebuilt once per run.** `RebuildsDatabase` uses `RefreshDatabase`, not `FastRefreshDatabase`: its `migrate:fresh` at a process's first test clears the rows the last run committed, and the `MigrationsEnded` listener writes the row-level security policies as the migrations end ([row-level-security.md](row-level-security.md)). Each parallel process has its own database.
- **The role exists before the processes start.** It belongs to the Postgres server, not to a database, so parallel processes migrating at once would race to create it. The composer script makes it first, and CI does the same in a step before the suite:

  ```json
  "pest": ["Composer\\Config::disableProcessTimeout", "@php artisan tenants:rls-role --env=testing", "./vendor/bin/pest --compact"],
  ```

  Every script that runs Pest against the database starts the same way.
- **Central tests still roll back.** A test outside the tenancy folders runs in a transaction on the central connection. If it initialises tenancy, `RebuildsDatabase` fails it by name: it belongs under `Tenanted/` or `Feature/Central/Tenancy/`.
- **Central tests that enter tenants are marked.** Tests under `Feature/Central/Tenancy/` create tenants and work inside them (a test that compares two tenants' rows, a test that runs a worker), so `EntersTenants` lets them commit too, without the fresh tenant `RunsInTenant` adds.

## Files

| Copy to | From |
|---|---|
| `tests/Pest.php` | [rls-testing/Pest.php](rls-testing/Pest.php) |
| `tests/TestCase.php` | [rls-testing/TestCase.php](rls-testing/TestCase.php) |
| `tests/Concerns/RebuildsDatabase.php` | [rls-testing/RebuildsDatabase.php](rls-testing/RebuildsDatabase.php) |
| `tests/Concerns/EntersTenants.php` | [rls-testing/EntersTenants.php](rls-testing/EntersTenants.php) |
| `tests/Concerns/RunsInTenant.php` | [rls-testing/RunsInTenant.php](rls-testing/RunsInTenant.php) |
| `tests/Concerns/Tables.php` | [rls-testing/Tables.php](rls-testing/Tables.php) |
| `tests/Feature/Central/Tenancy/SchemaTest.php` | [rls-testing/SchemaTest.php](rls-testing/SchemaTest.php) |

As in the other harness, `Pest.php` and `TestCase.php` are laravel-testing's files with the tenancy lines added; merge them into the project's own. `RebuildsDatabase` takes the place of `FastRefreshDatabase`, and the two never apply to the same test.

## The schema test

`SchemaTest` holds every table in the schema to one of two states: row-level security enabled and forced, with a policy, or named in `Tables::CENTRAL`. A new table fails it until its model uses `BelongsToTenant` or `BelongsToPrimaryModel`, or it is named central. A second test fails a central name with no table behind it, so the list can't keep a table that was renamed or dropped. Partitioned tables are checked; their partitions aren't, because the role is granted only the parent.

## A test with another tenant's rows

```php
<?php

declare(strict_types=1);

use App\Models\Order;
use App\Models\Tenant;

test("will list only the current tenant's orders", function (): void {
    Order::factory()->create(['reference' => 'ours']);
    inTenant(Tenant::factory()->create(), fn (): Order => Order::factory()->create(['reference' => 'theirs']));

    expect(Order::query()->withoutGlobalScopes()->pluck('reference')->all())->toBe(['ours']);
});
```

With the scope removed, the database alone keeps the other tenant's order out.

## Queue tests

A test that runs a worker, `artisan('queue:work', [..., '--stop-when-empty' => true])`, sits under `Feature/Central/Tenancy/`: the worker enters each job's tenant. A test of `queue:retry` also uses `WithConsoleEvents`, because the queue bootstrapper returns to central on the command's `CommandFinished`, which tests fire only with it.
