# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.6.1] - 2027-01-02

Running Rector with the house config no longer breaks working code.

✨ Added
- Rector pitfalls to watch for — clear its cache after changing the config, and check the diff for by-reference properties made `readonly`.

🐛 Fixed
- The house Rector config now skips rules that could break jobs, policies, tests, comparisons and other behaviour.
- Rector no longer stops partway through a file that passes `value(...)` as a callable.
- Rector keeps `Job::dispatch()` calls instead of rewriting them to the `dispatch()` helper.

## [0.6.0] - 2026-12-30

Money handled with the Laravel skills now never gets rounded unless the code says how.

🔧 Changed
- Money guidance now has your app define its own `Money` class using brick/money, replacing moneyphp/money and `MoneyFactory`, with explicit rounding and exact splitting of amounts.

🐛 Fixed
- Following the value object guidance no longer leaves a model marked as changed just because a money or coordinate value was read.
- Larastan setup and cast examples now give correct types, so model casts aren't read as strings and the cast's type check isn't reported as always true.

## [0.5.3] - 2026-12-30

✨ Added

- The Laravel testing skill now covers checking one thing by hand with a one-off Pest test instead of Tinker — it runs on the test database and leaves nothing behind (needs `pestphp/pest-plugin-agent` as a dev dependency).

## [0.5.2] - 2026-12-30

✨ Added

- Guidance for a slow Laravel test suite — what to check and speed up, and which changes Pest's `--tia` can miss.
- A rule that listeners of one event run in no set order — work that must happen in sequence belongs in one listener.

🔧 Changed

- Each test run, including one from a second checkout or agent worktree, now gets its own test database, and the safety guard accepts any database named after the main test one.

🗑️ Removed

- Fallback notes for older Laravel releases are gone from the models, policies and query builders skills, and the Laravel README now lists Laravel 13 only.

🐛 Fixed

- Tests in two checkouts no longer drop and rebuild each other's tenant databases in the multi-tenancy test setup.
- The Inertia starter kit setup now covers updating its Vite+ versions and clearing strict lint errors, so browser test packages install and the lint can pass.
- The recommended Rector config no longer makes model accessors protected, against the models skill's rule that they stay public.

## [0.5.1] - 2026-12-29

The Laravel quality skill's Rector config now works with Rector 2.9.

🔧 Changed

- Model examples now declare attribute accessors as `protected`, placed after the model's other methods.
- Enum and money examples now call methods directly on `new` objects, without wrapping parentheses.

🐛 Fixed

- The `laravel-quality` Rector config now runs on Rector 2.9 and picks up your PHP and Laravel versions from the project, so upgrades no longer mean editing it.

## [0.5.0] - 2026-12-29

Test setups now reset the database with Laravel's own `RefreshDatabase`, so a changed seeder is no longer missed.

🔧 Changed

- `laravel-testing` now uses Laravel's `RefreshDatabase` instead of the `plannr/laravel-fast-refresh-database` package — the test database is rebuilt on every run, and `schema:dump` can shorten slow rebuilds.
- `laravel-multi-tenancy`'s database-per-tenant test harness now builds on `RefreshDatabase` and recreates the testing tenant's database on every run — it picks up seeder changes and no longer needs `drop_tenant_databases_on_migrate_fresh`.

## [0.4.1] - 2026-12-28

✨ Added
- Installing the Laravel plugin with agntc also adds the engineering plugin's language-independent principles — `--alone` leaves it out, and existing installs need to add it themselves, since updating won't.

## [0.4.0] - 2026-12-25

🔧 Changed

- The Laravel Inertia skill now has shadcn components in `components/ui` formatted like the rest of your app's code — the starter kit's formatter exclusion for them is removed, alongside its lint exclusion.

## [0.3.1] - 2026-12-17

Laravel's Inertia skill now builds on a new React plugin instead of repeating the React toolchain and components itself.

✨ Added
- React plugin for the house's React setup without Laravel — one static check, stricter TypeScript and lint, the React Compiler, shadcn components left as generated, and every form control wired by one `FormField`.

🔧 Changed
- The laravel-inertia skill now covers only what Laravel and Inertia add (Wayfinder routes, server-only form validation, Vite config changes) and expects the react plugin installed beside it.
- In a Laravel app the react plugin's settings are adapted to `resources/js/`, and the `staged` block keeps Pint so PHP is still formatted on commit.

## [0.3.0] - 2026-12-16

Laravel skills now hold only the house's preferences, with version-bound workarounds moved to dated known-issues files.

💥 Breaking
- `laravel-workflows` skill removed — the Durable Workflow engine is no longer the house's pick, and the skills that pointed to it now say a workflow runs on whichever engine the project chooses.

✨ Added
- Row-level security guidance for a single shared Postgres tenant database — a restricted role, policies written in one transaction, grants last, and a test harness and schema test for it.
- Sign-up, reset-link and reset flows are rate limited, answer a throttled form with an error on `email`, and report a taken email beside the form's other errors, with the database's unique index as the last word.
- A project-owned queue tenancy bootstrapper that returns the worker to central after every attempt, released retries and `queue:retry` included.
- Dated `references/known-issues.md` files across the skills, each saying what was seen, on which versions, and how to tell it's fixed.
- Guidance to read unvalidated input strictly, since `?email[]=x` would otherwise cause a 500.
- `composer dev` guidance for Valet that skips Laravel's own server.
- Builders now declare `@extends Builder<Model>`, so `first()`, `get()` and `find()` are typed.

🔧 Changed
- `laravel-inertia` is now the house's departures from the React starter kit rather than a full setup, with stricter TypeScript and lint.
- `laravel-inertia` references ship as markdown code blocks, and lint and format skip `.agntc` and `.claude`, so installed skills no longer fail a project's type-aware lint.
- Sign-up and password reset in `laravel-auth` now follow the app's own flows, with shorter references and Fortify's page-route table moved to known issues.
- Skills cut restated framework docs, one project's code, and version workarounds, keeping each house choice with its reason.
- `laravel-multi-tenancy` is reorganised around database-per-tenant or row-level-security modes with one identification method, and the job rule is updated to the project's queue bootstrapper.

🐛 Fixed
- `DatabaseSeeder` now declares `@throws UnhandledMatchError`, so a `match` with no default arm passes Larastan level 8.
- Translated `->throws()` messages are asserted with `expect()->toThrow()`, since Pest evaluates `->throws()` arguments before the app boots.
- Queued jobs released for a retry no longer leave a worker in the previous tenant.

## [0.2.10] - 2026-12-16

Laravel skills gain sign-in that ends every session when trust changes and reveals no accounts, plus an Inertia front end and a rebuildable dev database.

## ✨ Added

- `laravel-auth` skill — session version that signs out every older session after a password reset or account claim, one answer from forgot-password whether or not an account exists, queued auth mail, Socialite sign-in with safe account linking, and Fortify kept for the flows it runs whole.
- `laravel-inertia` skill — Inertia 3 and React 19 in strict TypeScript on Vite+, Wayfinder's generated typed routes, `<Form>` wired through a `FormField` component, and shadcn components left as generated.
- `laravel-database` skill — migrations that change only the schema, seeders per environment built through factories, and a dev database that `composer db:fresh` always rebuilds.
- Larastan joins the default quality stack at level 8, with no baseline and no ignore comments.
- Architecture tests ship with the rules they pin — `resolve()` over `app()`, `env()` only in config, an action's shape, no route closures, no `down()` in migrations, and Pest's `php` and `security` presets.
- Tests refuse to run against any database but the test one — a missing `.env.testing` can no longer wipe the dev database.
- Guidance for asserting Inertia pages in feature tests.

## 🔧 Changed

- Vite+'s `vp staged` now formats each commit, with Pint on staged PHP and oxfmt on the front end, replacing lint-staged and `composer pint-dirty`.
- Controller and architecture guidance now covers Inertia surfaces, where controllers return pages or redirects instead of JSON.
- Support code such as tests, factories, seeders and migrations is held to the same care as product code.
- A new permission's grant now goes through a deploy step, never a migration.
- Tenant seeders no longer carry idempotency logic, since they run once on a fresh tenant database.
- The DTO test factory now finds its own factory class instead of using a custom factory-name resolver, so it passes Larastan; the `AppServiceProvider` reference file is gone.
- `phpunit.xml` now forces `APP_ENV=testing`, so a shell-exported `APP_ENV` can't send the suite to the dev database.
- The `environment()` helper reads the application through `resolve()` instead of `app()`.
- Synchronous listeners are now allowed where they must write the current request's session.

## 🗑️ Removed

- PHPStan's "optional, remove if noisy" stance, the old single debug-call architecture test, and the lint-staged setup are replaced by the new quality stack.

## [0.2.9] - 2026-12-15

🔧 Changed

- The laravel-enums skill now points to the leeovery/enums package instead of henzeb/enumhancer for comparison helpers, labels and dropdowns, and tells the agent to write `is{Case}()` predicates as real methods, since the package has no magic calls.

