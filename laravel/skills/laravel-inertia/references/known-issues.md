# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## `vp check` doesn't run Wayfinder's plugin

- **Seen:** vite-plus 1.11.0, @laravel/vite-plugin-wayfinder 0.1.11, 2026-12-16
- **What happens:** `vp check` reads the config without starting the plugins in `lazyPlugins()`, so Wayfinder doesn't regenerate `resources/js/routes`. The type check then runs against stale routes, or fails on missing ones in a fresh clone.
- **Affects:** `check` and `build` run `npm run routes` first.
- **Fixed when:** `vp check` in a fresh clone, with no `resources/js/routes`, passes without the `routes` step.
