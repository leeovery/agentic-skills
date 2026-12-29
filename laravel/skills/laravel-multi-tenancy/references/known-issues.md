# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## v4 has no tagged release

- **Seen:** stancl/tenancy dev-master at 6b9721c, 2026-12-16
- **What happens:** v4 is installed from `dev-master`, pinned by commit in `composer.lock`. v3, the latest tagged release, differs in namespaces and in how identification is configured.
- **Affects:** the whole skill, which is written against v4. When `composer.lock` shows v3, check each API against its vendor source.
- **Fixed when:** a v4 release is tagged and the project requires it.

## A job released for a retry leaves the worker in its tenant

- **Seen:** stancl/tenancy dev-master at 6b9721c, 2026-12-16
- **What happens:** stancl's `QueueTenancyBootstrapper` ends tenancy only on `JobProcessed` and `JobFailed`. A released job fires neither, so the worker stays in that job's tenant and the next job it takes, a central one included, runs there. This holds in every mode.
- **Affects:** the jobs rule: the project lists its own subclass, [QueueTenancyBootstrapper.php](QueueTenancyBootstrapper.php), which returns to central on `JobAttempted`, and never stancl's.
- **Fixed when:** stancl's bootstrapper ends tenancy after every attempt, released ones included (`JobAttempted`, or a listener on the release).

## The provider stub leaves seeding out

- **Seen:** stancl/tenancy dev-master at 6b9721c, 2026-12-16
- **What happens:** the published `TenancyServiceProvider` has `Jobs\SeedDatabase` commented out of the `TenantCreated` pipeline, so a new tenant gets no reference data.
- **Affects:** creating a tenant provisions it: add `SeedDatabase` to the pipeline, after the migration job.
- **Fixed when:** the published stub runs `SeedDatabase`.

## Row-level security needs the tenant model's database concerns

- **Seen:** stancl/tenancy dev-master at 6b9721c, 2026-12-16
- **What happens:** `PostgresRLSBootstrapper` builds the `tenant` connection from the tenant's database config, and `tenants:rls` reads the RLS user's config through the tenant model, though no tenant has a database of its own.
- **Affects:** under row-level security, the tenant model still `implements TenantWithDatabase` and uses `HasDatabase`. Its `TenantCreated` pipeline creates no database.
- **Fixed when:** the bootstrapper and the command work with a tenant model without `HasDatabase`.

## stancl's `tenants:rls` grants before it writes policies

- **Seen:** stancl/tenancy dev-master at 6b9721c, 2026-12-16
- **What happens:** `CreateUserWithRLSPolicies` creates the role, which grants it every table in the schema, then writes the policies outside a transaction, so a run that fails partway leaves tables granted with no policy. It names each policy after a hash of its body and skips those already present, so a policy edited by hand under that name, or a permissive one added beside it, survives.
- **Affects:** the project secures the tables with its own action, in one transaction with the grants last, and rewrites every policy on every run. Its `SecureTenantTablesCommand` takes the name `tenants:rls`, which replaces the package's only because the app's commands register after the package's; `php artisan tenants:rls --help` shows which one runs.
- **Fixed when:** stancl's command writes every policy before any grant, in one transaction, and rewrites policies rather than diffing them by name.

## `TraitRLSManager` looks for models relative to the working directory

- **Seen:** stancl/tenancy dev-master at 6b9721c, 2026-12-16
- **What happens:** `TraitRLSManager::$modelDirectories` defaults to `['app/Models']`, a path relative to the working directory, so a command run from elsewhere finds no models and writes no policies.
- **Affects:** row-level security: set it to `[app_path('Models')]` in the `TenancyServiceProvider`.
- **Fixed when:** the default is an absolute path.

## A faked queue carries no tenant

- **Seen:** stancl/tenancy, version not recorded, 2026-10-13
- **What happens:** stancl stamps the tenant key into a job's payload only on a real push, so under `Queue::fake()` a pushed job names no tenant.
- **Affects:** a central test of the fan-out asserts how many jobs were pushed, not which tenant each belongs to.
- **Fixed when:** a faked push carries the tenant key.

## `FastRefreshDatabase`'s transaction hook

- **Seen:** plannr/laravel-fast-refresh-database, version not recorded, 2026-10-13
- **What happens:** `FastRefreshDatabase` calls `beginDatabaseTransaction()` once its migrations are in place, the only moment the testing tenant can be created before the central transaction opens. `FastRefreshDatabaseWithTenancy` overrides that method, an internal the package doesn't document.
- **Affects:** the database-per-tenant test harness, which creates the testing tenant in that override.
- **Fixed when:** never a fix, but a breakage: if a release renames the method or calls it elsewhere, tenanted tests write to the central database or lose the testing tenant's row. Check the harness after upgrading the package.

## `FastRefreshDatabase` misses a changed seeder

- **Seen:** plannr/laravel-fast-refresh-database, version not recorded, 2026-10-13
- **What happens:** it checksums migration files only, so a changed seeder doesn't rebuild the test database, and the tests keep the data the old seeder wrote. Delete `storage/app/migration-checksum_*.txt` to force the rebuild.
- **Affects:** the database-per-tenant test harness, the only one still on it: reference data seeded with `$seed = true`, and the testing tenant's own seeders.
- **Fixed when:** changing a seeder alone rebuilds the test database on the next run.

## Pest's `uses()->in()` and nested folders

- **Seen:** pestphp/pest, version not recorded, 2026-10-13
- **What happens:** Pest throws when a directory and a directory inside it are given different test case classes, while traits given to a nested directory merge. A trait it applies lands on the generated test class, so it overrides a method a parent test case defines.
- **Affects:** the test harnesses: the `Tenanted/` marker is a trait, never a second test case, and the tenancy wrapper is applied through `uses()`, never on a parent test case, where a plain `RefreshDatabase` on the test class would override its `beginDatabaseTransaction()`.
- **Fixed when:** Pest allows nested test case classes; the trait override is PHP's rule and won't change.

## Tests fire console events only with `WithConsoleEvents`

- **Seen:** laravel/framework v13.47.0, 2026-12-16
- **What happens:** a test that runs an artisan command fires `CommandFinished` only when it uses `WithConsoleEvents`.
- **Affects:** a test of `queue:retry` under the project's queue bootstrapper, which returns to central on that command's `CommandFinished`: the test uses `WithConsoleEvents`.
- **Fixed when:** the bootstrapper no longer listens to `CommandFinished`, or tests fire console events without the trait.
