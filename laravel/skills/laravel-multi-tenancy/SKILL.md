---
name: laravel-multi-tenancy
description: Tenancy on stancl/tenancy v4, with a database per tenant or one shared Postgres database under row-level security. Central code is marked, scheduled tenant work fans out per tenant, and a queued job runs in its tenant and returns to central. Use only in a multi-tenant app, when writing central code, provisioning, a queued job's tenancy, scheduled tenant work, row-level security, or tenant tests.
---

# Laravel Multi-Tenancy

In a multi-tenant app every line of code runs in one of two contexts: central (the app itself: tenants, plans, sign-up) or one tenant's. Tenant code is ordinary Laravel code that never mentions the tenant. Central code is the marked exception, and the only code that moves between contexts.

This skill targets stancl/tenancy v4. Read [references/known-issues.md](references/known-issues.md) when stancl's queue, provisioning or row-level security misbehaves.

## Rules

- **One mode and one identification method per project.** Tenant data lives in a database per tenant, or one shared database, with or without Postgres row-level security; a request names its tenant by domain, path segment or header. Follow the choice the project has made, and don't mix modes or methods without a reason the project states.
- **Tenant code uses the normal layout; central code is marked.** Central actions, DTOs and HTTP sit under a `Central` level (`Actions/Central/Tenant/CreateTenantAction`, `Data/Central/`, `Http/Central/`, `routes/central.php`). Code without the marker may assume a tenant is initialised; code with it must not touch tenant tables.
- **The tenant's key is public.** It travels in the header, path or database name, so `models.id_generator` is `ULIDGenerator` or `UUIDGenerator` to match the project's public ids, never an incrementing int. `tenants` is the one table whose primary key is stancl's string id rather than the auto-increment `id` that [laravel-models](../laravel-models/SKILL.md) keeps.
- **Creating a tenant provisions it.** `Tenant::query()->create()` runs the package's provisioning pipeline; never create, migrate or seed a tenant database by hand. Reference data every tenant needs (roles, defaults) goes in the tenant seeder, which runs once on the tenant's fresh database, so it carries no idempotency logic ([laravel-database](../laravel-database/SKILL.md)).
- **No `DB::transaction` around tenant creation.** The database is created on a separate host connection, so rolling back the central transaction leaves an orphaned database behind.
- **Identification uses the package middleware directly.** Set it as `identification.default_middleware`, and list it in each tenant surface's middleware group in the MiddlewareBooter (`$middleware->group('api_v1', [InitializeTenancyByRequestData::class])`), stacked after `api` or `web` as [laravel-routing](../laravel-routing/SKILL.md) describes. Central surfaces need nothing. A header's name or a domain is configuration: never subclass the middleware to change it.
- **Jobs carry the tenant in the payload, and the worker returns to central after every attempt.** A job dispatched in a tenant runs in that tenant, and one dispatched centrally runs central. Never pass the tenant to a job's constructor or add a tenancy trait. List the project's own queue bootstrapper in `tenancy.bootstrappers`, in every mode: it enters the payload's tenant, or none, before each attempt, returns to central after it, released attempts included, and does the same around `queue:retry`. Copy it from [references/QueueTenancyBootstrapper.php](references/QueueTenancyBootstrapper.php).
- **The scheduler runs central.** Scheduled work over tenant data fans out: the scheduler calls a central action that dispatches one job per tenant from inside that tenant's context, as in the example. A tenant query in a scheduled action without the fan-out reads the central database.
- **Use stancl's API directly:** `tenant()` for the current tenant, `$tenant->run(fn)` to run code as a tenant, `tenancy()->central(fn)` to step out. Each restores the previous context. When the project wraps these in its own facade, use the wrapper.

## Example

The scheduler's fan-out, central code that runs tenant work:

```php
<?php

declare(strict_types=1);

namespace App\Actions\Central\Order;

use App\Jobs\ExpireStaleOrdersJob;
use App\Models\Tenant;

class ExpireStaleOrdersForAllTenantsAction
{
    public function __invoke(): void
    {
        Tenant::query()
            ->lazyById()
            ->each(function (Tenant $tenant): void {
                $tenant->run(function (): void {
                    ExpireStaleOrdersJob::dispatch();
                });
            });
    }
}
```

The job is an ordinary job wrapping the tenant-side `ExpireStaleOrdersAction` ([laravel-jobs](../laravel-jobs/SKILL.md)); it runs in the tenant it was dispatched in, and one tenant's failure can't stop the others.

## One shared database under row-level security

The package's scope is the first layer; Postgres row-level security is the second, so a query that steps around the scope (raw SQL, `withoutGlobalScopes()`, a model that lost its trait) still sees only the current tenant's rows.

- **Isolation is enforced in the database.** The tenant connection signs in as one shared role, and Postgres policies hold it to the current tenant's rows, on reads and on writes. Every central model, and the session, cache and queue, stay on the central connection.
- **The role is a plain login role.** `LOGIN NOSUPERUSER NOBYPASSRLS`, and nothing more: no `REPLICATION` or `CREATEROLE`, no membership of another role, no ownership of a relation. Each of those reads every tenant's rows or can come to, so the project refuses a role that has any of them.
- **The policies are written in one transaction, with the grants last.** The project's own action vets the role, rewrites the policies, enables and forces row-level security on every tenant table, partitioned ones too, revokes everything from the role and from `PUBLIC`, and only then grants the tenant tables. A failure anywhere rolls the whole run back, so no table is ever granted without its policy.
- **Every run rewrites every policy; none diffs them.** Every policy on a tenant table is dropped and written afresh, whatever its name, so no policy edited or added by hand outlives a run.
- **Every migration run secures the tables.** A listener runs the action as the migrations end, and `tenants:rls` by hand runs the same action.

Read [references/row-level-security.md](references/row-level-security.md) when setting up row-level security, or changing the role, the policies or the grants.

## Reach for these when the situation calls for it

**A package keeps state that must differ per tenant** (a cache key, a config value, a singleton's setting). Write a bootstrapper in `app/Bootstrappers/`, list it in `tenancy.bootstrappers`, and undo in `revert()` exactly what `bootstrap()` did.

**spatie/laravel-permission with teams, the tenant as the team.** A bootstrapper sets the permission team to the tenant's key in `bootstrap()` and restores the previous team in `revert()`. Both times it forgets the loaded roles and permissions of every signed-in user, on every guard: they are the previous tenant's.

## Testing

Tests that run in a tenant live in a `Tenanted/` folder (`tests/Feature/Tenanted/Api/V1/OrderTest.php`) and run in one testing tenant, kept between runs, with both databases wrapped in a transaction per test. A test there reads like any other: it never creates or mentions the tenant, and HTTP calls carry the tenant automatically. Every other test runs central. The project keeps laravel-testing's one `TestCase`, but swaps `FastRefreshDatabase` for a tenancy-aware wrapper of it. Read [references/tenancy-testing.md](references/tenancy-testing.md) when setting up or changing that harness, or writing a central test that creates tenants. Test style is [laravel-testing](../laravel-testing/SKILL.md)'s.

With one shared database under row-level security, that harness can't work: once tenancy is initialised the app is on the role's own connection, which can't see rows inside the central connection's open transaction. Each tenanted test there gets a fresh tenant and commits, in the same folders with the same markers. Read [references/rls-testing.md](references/rls-testing.md) when setting up or changing that harness, or when a new table fails its schema test.

## Anti-patterns

- ❌ `DB::transaction` around `Tenant::query()->create()`, or creating, migrating or seeding a tenant database by hand.
- ❌ A scheduled action that queries tenant tables without fanning out per tenant.
- ❌ A subclass of an identification middleware that only changes its header or domain.
- ❌ Any run that grants the role a table before the table's policy is written.
- ❌ A row-level security role with any attribute, membership or ownership beyond `LOGIN`.
- ❌ Comparing policies by name to decide which to rewrite.

## Related

- [laravel-actions](../laravel-actions/SKILL.md): actions, the sweep-and-dispatch pattern the fan-out follows
- [laravel-jobs](../laravel-jobs/SKILL.md): the jobs the fan-out dispatches
- [laravel-routing](../laravel-routing/SKILL.md): surfaces, route files and their middleware groups
- [laravel-providers](../laravel-providers/SKILL.md): the MiddlewareBooter and ScheduleBooter
- [laravel-models](../laravel-models/SKILL.md): model structure and public ids
- [laravel-architecture](../laravel-architecture/SKILL.md): the layout the `Central` marker sits in
- [laravel-testing](../laravel-testing/SKILL.md): test style
- [laravel-database](../laravel-database/SKILL.md): migrations and seeders, tenant ones included
