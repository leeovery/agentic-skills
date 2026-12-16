# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## The local disk's routes are closures

- **Seen:** laravel/framework 13.47.0, 2026-12-16
- **What happens:** when the `local` disk serves files, Laravel registers `storage.local` and `storage.local.upload` itself, each routed to a closure, so the arch test that holds every route to a controller fails on them.
- **Affects:** the route arch test leaves them out by name.
- **Fixed when:** `php artisan route:list --name=storage.local` shows a controller class for each. Then empty `$frameworkRoutes`.
