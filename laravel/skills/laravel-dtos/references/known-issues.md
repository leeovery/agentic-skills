# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## `from()` formats a date and parses it back

- **Seen:** spatie/laravel-data 4.23.1, 2026-12-16 (first recorded 2026-10-13)
- **What happens:** a date object passed to `from()`, test factories included, is formatted with the first `date_format` entry and parsed back into the property's `CarbonImmutable`. With `DATE_ATOM` the seconds and offset survive and the microseconds are dropped, so a factory date compares equal only to the second. A first entry without a time or offset loses them.
- **Affects:** "`date_format` is `DATE_ATOM`", and "Dates are date objects" in the test factories
- **Fixed when:** a `CarbonImmutable` passed through `from()` keeps its microseconds
