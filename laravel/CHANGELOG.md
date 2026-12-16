# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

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

