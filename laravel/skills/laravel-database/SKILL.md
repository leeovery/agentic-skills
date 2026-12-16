---
name: laravel-database
description: Migrations change only the schema and run forward, seeders build each environment's data through factories, and composer db:fresh can always rebuild the dev database. Use when writing or changing a migration or seeder, changing the schema, or adding data a developer needs locally.
---

# Laravel Database

The development database is always rebuildable. `composer db:fresh` drops it, runs every migration and seeds it, and nothing a developer needs is lost, because whatever must survive lives in a seeder. That's what lets a schema change edit its migration in place until the first deploy: the rebuild brings the edit in. Migrations hold the schema and nothing else. Seeders hold the data, built through factories, each environment getting its own set.

## Rules

- **`composer db:fresh` rebuilds the dev database at any time.** It runs `migrate:fresh --seed`. Rows added by hand to try something are fine, since they're gone at the next rebuild. Anything that must persist, such as a record a feature is tried against, goes in a seeder. The rebuild is how a changed migration or seeder reaches the dev database.
- **Until the first deploy, a schema change edits the migration that created the table.** No migration alters a table the project made. No live database has run the old version, so there's nothing to break, and the migrations folder reads as the schema as it is, one file per table. Whether the project has deployed is in its `CLAUDE.md` or README; when neither says, ask.
- **After the first deploy, a migration that has run is never edited.** A change is a new migration. A deployed database never runs an edited migration again, so the edit never reaches production, and a fresh build stops matching it.
- **The project's own migrations have no `down()`.** Before the first deploy, `db:fresh` replaces a rollback. After it, a mistake is fixed by a new migration going forward. A `down()` is code nothing runs, so nothing tests it.
- **A package's published migrations stay as published,** `down()` included, unless the project needs to change them. A re-publish after a package update then diffs cleanly against the old copy.
- **A migration never moves data.** No queries, no model calls, no backfills. A migration runs again on every fresh build, long after the models and code it would lean on have changed, and a data step that fails leaves the schema half-applied. Data on a deployed database changes in a deploy step of its own.
- **`DatabaseSeeder` has one shape.** It seeds reference data every environment needs first, such as roles and permissions. Then it returns in production. Then it runs a `match` on the environment, which calls a method per environment, and each method calls a list of focused seeders. The `match` has no `default` arm, so an environment with no branch fails loudly instead of seeding nothing; `run()` declares `@throws UnhandledMatchError`, which tells Larastan the miss is meant.
- **One seeder per kind of data.** `LocalUserSeeder`, `ProductSeeder`, `OrderSeeder`: an environment's method picks which it gets, and a seeder serves any environment that lists it.
- **Seeders build through factories and their states, never domain actions.** `Order::factory()->for($user)->shipped()->create()`. An action carries business rules and side effects (events, mail, jobs) and changes with the domain; a factory state already knows how to build each shape ([laravel-testing](../laravel-testing/SKILL.md) owns factories).
- **No idempotency logic in a seeder.** No `firstOrCreate()`, `updateOrCreate()` or lookup-and-delete. Seeders run once, on a fresh database: a rebuild, a test run, a new tenant. Code that guards a second run is dead weight, and it hides a seeder that runs twice.
- **Migrations, seeders and factories get the product's care.** Review, refactor and dry them up like any other code. A seeder grows a focused seeder of its own; it isn't appended to ([laravel-architecture](../laravel-architecture/SKILL.md)).

## Example

`composer.json`:

```json
"scripts": {
    "db:fresh": ["Composer\\Config::disableProcessTimeout", "@php artisan migrate:fresh --seed"]
}
```

`database/seeders/DatabaseSeeder.php`:

```php
<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use UnhandledMatchError;

class DatabaseSeeder extends Seeder
{
    /**
     * @throws UnhandledMatchError
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
        ]);

        if (environment('production')) {
            return;
        }

        match (environment()) {
            'local' => $this->localSeed(),
            'testing' => $this->testingSeed(),
            'dev' => $this->devSeed(),
        };
    }

    private function localSeed(): void
    {
        $this->call([
            LocalUserSeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
        ]);
    }

    private function testingSeed(): void
    {
        $this->call([]);
    }

    private function devSeed(): void
    {
        $this->call([
            ProductSeeder::class,
        ]);
    }
}
```

`environment()` is the app's helper ([laravel-providers](../laravel-providers/SKILL.md)). The environments are the project's own; list each non-production one it has.

`database/seeders/LocalUserSeeder.php`, the developer's own account:

```php
<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class LocalUserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()
            ->withRole(Role::Admin)
            ->create([
                'name' => config('app.dev_name'),
                'email' => config('app.dev_email'),
            ]);
    }
}
```

`config/app.php` reads `'dev_name' => env('DEV_NAME')` and `'dev_email' => env('DEV_EMAIL')`, set in `.env-local`, so a fresh rebuild always has an account to sign in with. `withRole()` stands for however the project's factories grant a role.

A migration, with `up()` alone:

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->ulid()->unique();
            $table->foreignId('user_id')->constrained();
            $table->string('reference')->unique();
            $table->timestamps();
        });
    }
};
```

`tests/Architecture/MigrationTest.php` holds the `down()` rule:

```php
<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Finder\SplFileInfo;

// A package's published migrations keep their down(): name each one here.
$published = [];

test('will not give a migration a down method', function (string $path): void {
    expect(method_exists(require $path, 'down'))->toBeFalse();
})->with(fn (): array => collect(File::allFiles(database_path('migrations')))
    ->map(fn (SplFileInfo $file): string => $file->getPathname())
    ->reject(fn (string $path): bool => Str::contains($path, $published))
    ->values()
    ->all());
```

## Reach for these when the situation calls for it

**A deployed app gains reference data**, such as a new permission. Add it to the reference seeder so a fresh database gets it, and run a deploy step that adds it where the app already runs. Never a migration. [laravel-policies](../laravel-policies/SKILL.md) lists every place a new permission touches.

**The app is multi-tenant.** The same rules hold for the tenant migrations and the tenant seeder, which runs once on each new tenant's fresh database ([laravel-multi-tenancy](../laravel-multi-tenancy/SKILL.md)).

**The tests seed reference data** with `$seed = true`, so a changed seeder needs the test database rebuilt; [laravel-testing](../laravel-testing/SKILL.md) says how.

## Anti-patterns

- ❌ `public function down(): void` in the project's own migration.
- ❌ `DB::table('orders')->update([...])`, a model query or a backfill in a migration.
- ❌ `2026_03_01_000000_add_status_to_orders_table.php` before the first deploy.
- ❌ Editing a migration a deployed database has already run.
- ❌ `resolve(CreateOrderAction::class)(...)` in a seeder.
- ❌ `User::query()->firstOrCreate([...])`, `updateOrCreate()`, or a delete-then-insert in a seeder.
- ❌ A row created by hand in the dev database that a feature depends on.
- ❌ One `DatabaseSeeder` that builds everything inline, or a seeder appended to until it does several jobs.

## Related

- [laravel-models](../laravel-models/SKILL.md): which columns a table carries, the auto-increment id and the public ulid
- [laravel-testing](../laravel-testing/SKILL.md): factories and their states, `$seed = true`
- [laravel-policies](../laravel-policies/SKILL.md): adding a permission where roles already exist
- [laravel-multi-tenancy](../laravel-multi-tenancy/SKILL.md): tenant migrations and the tenant seeder
- [laravel-providers](../laravel-providers/SKILL.md): the `environment()` helper and the env templates
- [laravel-architecture](../laravel-architecture/SKILL.md): support code gets the product's care
