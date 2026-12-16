# Row-level security on one shared Postgres database

`BelongsToTenant` scopes every Eloquent query, but a query that steps around it (raw SQL, `withoutGlobalScopes()`, a model that lost its trait) reads every tenant's rows. Row-level security puts the database under the scope: the tenant connection signs in as a role that Postgres policies hold to the current tenant's rows, on reads and on writes. The scope stays as the first layer; the database is the second.

## What the app needs

- **`PostgresRLSBootstrapper` in `tenancy.bootstrappers`.** On initialisation it switches the default connection to `tenant`, a copy of the central connection signed in as `tenancy.rls.user`, and sets `tenancy.rls.session_variable_name` to the tenant key on each PDO it opens. Every policy compares the tenant column with that variable. The variable's name needs a namespace (`app.current_tenant`), because Postgres reserves the bare names for its own settings.
- **`tenancy.rls.manager` is `TraitRLSManager`**, so the tables that get a policy are the tables of the models using `BelongsToTenant` or `BelongsToPrimaryModel`, the same models the scope covers. Set `TraitRLSManager::$modelDirectories` to `[app_path('Models')]` in the `TenancyServiceProvider`: the default, `app/Models`, is relative to the working directory.
- **The tenant model keeps `TenantWithDatabase` and `HasDatabase`.** The bootstrapper builds the tenant connection from the tenant's database config, though no tenant has a database of its own. Its `TenantCreated` pipeline creates no database.
- **Every central model uses `CentralConnection`, and the database session, cache and queue name the central connection** in their config. Once tenancy is initialised the default connection is the role's, which is granted only the tenant tables.
- **`TENANCY_RLS_USERNAME` and `TENANCY_RLS_PASSWORD` are set in every environment**, testing included. The role is one for all tenants, never one per tenant.

## The role

The tenant connection signs in as a plain login role: `LOGIN NOSUPERUSER NOBYPASSRLS`, and nothing else. Refuse a role that has any of these, because each reads every tenant's rows or can come to:

| Refuse | Because |
|---|---|
| `SUPERUSER` | Policies don't apply to it |
| `BYPASSRLS` | Policies don't apply to it |
| `REPLICATION` | It can stream every row |
| `CREATEROLE` | It can grant itself other roles |
| Membership of any role | It holds that role's grants: `pg_read_all_data` reads every table whatever is revoked from the role itself, and a member of the tables' owner can turn their security off |
| Owning any relation | An owner can turn its table's row-level security off |

`CreateRowLevelSecurityRoleAction` makes the role when the server has none and vets the one it finds. A role belongs to the server, not to a database, so `php artisan tenants:rls-role` makes it once, before anything that runs in parallel; parallel test processes would race to make it.

## Securing the tables

stancl's own `tenants:rls` grants the role every table first and writes the policies after, so a run that fails partway leaves a table the role can read with no policy on it. The project writes the policies itself, in `SecureTenantTablesAction`, in one transaction, in this order:

1. **Vet the role.** A role that gets around row-level security makes every later step pointless, so the run stops before it changes anything.
2. **Drop every policy on the tenant tables, then write each afresh.** Every policy on those tables goes, whatever its name. A table that is no longer a tenant table loses the policy written for it and its row-level security: forced with no policy, it would refuse every row to its owner, the central connection.
3. **Enable and force row-level security on every tenant table**, partitioned tables (`relkind` `p`) as well as ordinary ones (`r`). Forced, so the policy binds the table's owner too.
4. **Revoke everything from the role and from `PUBLIC`**, tables and sequences, in the schema. Every role holds what `PUBLIC` is granted, so revoking from the role alone leaves `PUBLIC`'s grants in place. `TRUNCATE` ignores policies and `TRIGGER` runs code as whoever writes the table, so the role never keeps `ALL`.
5. **Grant the tenant tables last**: `SELECT, INSERT, UPDATE, DELETE` on each, `USAGE` on its sequences, `CONNECT` on the database and `USAGE` on the schema. The central tables (users, memberships, sessions, the framework's own) stay out of the role's reach.

A failure anywhere rolls the whole run back, so a table is never granted without its policy.

### Rewrite on every run; never diff

The action drops and writes every tenant table's policy on every run, even when nothing changed. A run that compares policies by name and skips the ones already there misses a policy edited by hand under the same name, and an extra permissive policy added beside it. Permissive policies combine with OR, so one `USING (true)` beside the real policy opens the table to every tenant.

## When it runs

- **Every migration run.** The `SecureTenantTables` listener vets the role on `MigrationsStarted`, so a server that refuses it fails before any migration commits, and runs the action on `MigrationsEnded`. Laravel fires both only when a migration runs, rollbacks included. Event discovery registers the listener from `app/Listeners` by its `handle…` methods.
- **`--pretend` writes nothing.** Both handlers return when the event's options carry `pretend`.
- **`php artisan tenants:rls` by hand.** The project's `SecureTenantTablesCommand` takes the package's name, and replaces the package's command because the app's commands load after it, so the command run by hand secures exactly as migrations do.

## Files

| Copy to | From |
|---|---|
| `app/Actions/Central/Tenancy/CreateRowLevelSecurityRoleAction.php` | [CreateRowLevelSecurityRoleAction.php](CreateRowLevelSecurityRoleAction.php) |
| `app/Actions/Central/Tenancy/SecureTenantTablesAction.php` | [SecureTenantTablesAction.php](SecureTenantTablesAction.php) |
| `app/Listeners/SecureTenantTables.php` | [SecureTenantTables.php](SecureTenantTables.php) |
| `app/Console/Commands/SecureTenantTablesCommand.php` | [SecureTenantTablesCommand.php](SecureTenantTablesCommand.php) |
| `app/Console/Commands/CreateRowLevelSecurityRoleCommand.php` | [CreateRowLevelSecurityRoleCommand.php](CreateRowLevelSecurityRoleCommand.php) |
| `app/Exceptions/TenancyException.php` | [TenancyException.php](TenancyException.php) |

The test harness for this mode, and the schema test that holds every table to a policy or the central list, are in [rls-testing.md](rls-testing.md).
