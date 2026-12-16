# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## `DevCommands` is recent

- **Seen:** laravel/framework v13.45.0 and v13.47.0 ship it, 2026-12-16; the release that added it isn't recorded
- **What happens:** `Illuminate\Foundation\DevCommands` is recent. On a framework without it, `bootDevCommands()` fails on a missing class.
- **Affects:** "Valet serves the app locally": `bootDevCommands()`.
- **Fixed when:** every project is on a framework that ships `DevCommands`.
