# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

The test tools' own quirks (Pest, PHPStan, Larastan, `FastRefreshDatabase`) are in [laravel-quality](../../laravel-quality/SKILL.md).

## Saloon's stray-request guard stacks

- **Seen:** saloonphp/saloon, version not recorded, 2026-10-13; still so in v4.5.3 (source read 2026-12-16)
- **What happens:** `Saloon\Config::preventStrayRequests()` adds a global middleware each time it's called, so calling it in `setUp()` piles up one check per test.
- **Affects:** "No real outbound requests": the guard is called once, at the top of `tests/Pest.php`.
- **Fixed when:** calling it twice leaves one check in `Config::globalMiddleware()`.

## The test database guard relies on `setUp()`'s order

- **Seen:** laravel/framework v13.47.0, 2026-12-16
- **What happens:** `TestCase::setUp()` creates the app before a parallel process creates its database copy and before `RefreshDatabase` or `FastRefreshDatabase` rebuilds anything, so a guard in `createApplication()` throws before anything is written.
- **Affects:** "The tests refuse any database but the test one": the guard's place in `createApplication()`.
- **Fixed when:** this holds as long as `setUp()` keeps that order. After a framework upgrade, point `.env.testing` at another database and check the suite throws before touching it.
