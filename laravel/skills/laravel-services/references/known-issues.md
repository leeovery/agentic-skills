# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## `sendAndRetry()` is deprecated

- **Seen:** saloonphp/saloon v3, 2026-10-13
- **What happens:** `$connector->sendAndRetry(...)` still works but is deprecated; retries are configured with `$tries` and `$retryInterval` (milliseconds) on the connector or the request.
- **Affects:** the transient-failures reach-for: retries live on the connector or the request.
- **Fixed when:** the method is gone, or no longer marked deprecated in the installed Saloon.
