# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## Testbench's `$app` parameter is untyped

- **Seen:** orchestra/testbench, version not recorded, 2026-10-13
- **What happens:** Testbench declares `$app` untyped in `getPackageProviders()` and `defineEnvironment()`; typing it in the package's `TestCase` narrows the parameter in an override, a fatal error.
- **Affects:** the package's `TestCase`: `$app` stays untyped in both methods.
- **Fixed when:** Testbench's own signatures type `$app`.

## A migration named `.php.stub` never runs

- **Seen:** spatie/laravel-package-tools with Laravel's migrator, version not recorded, 2026-10-13
- **What happens:** with `runsMigrations()`, the migrator loads only paths ending in `.php` and skips a `.php.stub` file without a word, so the package's tables never appear.
- **Affects:** the package-owns-tables reach-for: migration files are named `.php`.
- **Fixed when:** a `.php.stub` migration runs under `runsMigrations()`.
