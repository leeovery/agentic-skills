# Row-level security on one shared Postgres database

`BelongsToTenant` scopes every Eloquent query, but a query that steps around it (raw SQL, `withoutGlobalScopes()`, a model that lost its trait) reads every tenant's rows. Row-level security puts the database under the scope: the scope stays as the first layer, and the database is the second.

These are sketches of the house's mechanism, not code to copy whole. Its first implementation hasn't yet run in production. stancl's own pieces it works around are in [known-issues.md](known-issues.md).

## What the app needs

- **`tenancy.rls.manager` is `TraitRLSManager`**, so the tables that get a policy are the tables of the models using `BelongsToTenant` or `BelongsToPrimaryModel`, the same models the scope covers.
- **Every central model uses `CentralConnection`, and the database session, cache and queue name the central connection** in their config. Once tenancy is initialised the default connection is the role's, which is granted only the tenant tables.

## The role

The role belongs to the server, not to a database, so `php artisan tenants:rls-role` makes it once, before anything runs in parallel; parallel test processes would race to make it. The command calls an action that makes the role when the server has none and vets the one it finds, refusing a role that can get around row-level security:

```php
$getsAround = DB::connection(config('tenancy.database.central_connection'))
    ->table('pg_roles')
    ->where('rolname', $username)
    ->where(fn (Builder $query): Builder => $query
        ->where('rolsuper', true)
        ->orWhere('rolbypassrls', true)
        ->orWhere('rolreplication', true)
        ->orWhere('rolcreaterole', true)
        ->orWhereExists(fn (Builder $q): Builder => $q->from('pg_auth_members')->whereColumn('member', 'pg_roles.oid'))
        ->orWhereExists(fn (Builder $q): Builder => $q->from('pg_class')->whereColumn('relowner', 'pg_roles.oid')))
    ->exists();
```

A new role is `CREATE ROLE … LOGIN NOSUPERUSER NOBYPASSRLS PASSWORD …`. The name goes into the SQL unbound, since `CREATE ROLE` takes no parameters, so the action checks it against `^[a-z_][a-z0-9_]*$` first.

## Securing the tables

`SecureTenantTablesAction` runs on the central connection, in one transaction, in this order:

```php
$central->transaction(function (): void {
    ($this->createRowLevelSecurityRoleAction)();

    $this->dropEveryPolicyOnTenantTables();
    $this->writePolicies();
    $this->enableAndForceRowLevelSecurity();
    $this->revokeEverythingFromRoleAndPublic();
    $this->grantTenantTables();
});
```

1. **Vet the role.** A role that gets around row-level security makes every later step pointless, so the run stops before it changes anything.
2. **Drop every policy on the tenant tables, then write each afresh** from the manager's queries. Every policy on those tables goes, whatever its name. A table that is no longer a tenant table loses the policy written for it and its row-level security: forced with no policy, it would refuse every row to its owner, the central connection.
3. **Enable and force row-level security on every tenant table**, partitioned tables (`relkind` `p`) as well as ordinary ones (`r`). Forced, so the policy binds the table's owner too.
4. **Revoke everything from the role and from `PUBLIC`**, tables and sequences, in the schema. Every role holds what `PUBLIC` is granted, so revoking from the role alone leaves `PUBLIC`'s grants in place. `TRUNCATE` ignores policies and `TRIGGER` runs code as whoever writes the table, so the role never keeps `ALL`.
5. **Grant the tenant tables last**: `SELECT, INSERT, UPDATE, DELETE` on each, `USAGE` on its sequences, `CONNECT` on the database and `USAGE` on the schema. The central tables (users, memberships, sessions, the framework's own) stay out of the role's reach.

A failure anywhere rolls the whole run back, so a table is never granted without its policy.

### Rewrite on every run; never diff

A run that compares policies by name and skips the ones already there misses a policy edited by hand under the same name, and an extra permissive policy added beside it. Permissive policies combine with OR, so one `USING (true)` beside the real policy opens the table to every tenant.

## When it runs

- **Every migration run.** A listener vets the role on `MigrationsStarted`, so a server that refuses it fails before any migration commits, and runs the action on `MigrationsEnded`. A `--pretend` run writes nothing:

  ```php
  public function handleMigrationsEnded(MigrationsEnded $event): void
  {
      if (($event->options['pretend'] ?? false) === true) {
          return;
      }

      ($this->secureTenantTablesAction)();
  }
  ```

- **`php artisan tenants:rls` by hand.** The project's command takes the package's name and runs the same action, so a run by hand secures exactly as migrations do.

The test harness for this mode, and the schema test that holds every table to a policy or the central list, are in [rls-testing.md](rls-testing.md).
