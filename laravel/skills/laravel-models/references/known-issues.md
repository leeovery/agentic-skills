# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## Model attributes need a recent Laravel

- **Seen:** laravel/framework 12.x and 13.0, 2026-10-13
- **What happens:** `#[UseEloquentBuilder]` arrived in 12.19 and `#[UsePolicy]` in 12.18; the attributes that replace model properties (`#[Table]`, `#[Hidden]`, `#[Appends]`, `#[Touches]`) arrived in 13. On an older release the attribute is ignored. Below 12.19 the builder is registered by overriding `newEloquentBuilder()` ([laravel-query-builders](../../laravel-query-builders/SKILL.md)); below 12.18 the policy is found by naming convention; below 13 the properties stay.
- **Affects:** "Register collaborators with attributes" and "Attributes replace model properties too"
- **Fixed when:** the project is on Laravel 13 or later
