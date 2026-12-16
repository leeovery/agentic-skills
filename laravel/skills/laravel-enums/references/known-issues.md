# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## `dropdown()` looks labels up by case name

- **Seen:** leeovery/enums, version not recorded, 2026-10-13
- **What happens:** `dropdown()` looks each case's label up in `labels()` by `$case->name`. A `labels()` map keyed by `->value` silently falls back to showing case names.
- **Affects:** `HasLabel`'s `labels()` override when the project has leeovery/enums
- **Fixed when:** `dropdown()` finds a label keyed by `->value`
