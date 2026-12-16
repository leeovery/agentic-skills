# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## `#[UsePolicy]` needs Laravel 12.18

- **Seen:** laravel/framework 12.18, 2026-10-13
- **What happens:** the attribute doesn't exist below 12.18. There, auto-discovery finds `App\Policies\OrderPolicy` by name, and a policy outside that convention is registered with `Gate::policy()` in a provider's `boot()`.
- **Affects:** "Wire the policy with `#[UsePolicy]` on the model".
- **Fixed when:** the project is on 12.18 or later.

## `HandlesAuthorization` from the old policy stub

- **Seen:** Laravel's older `make:policy` stub, version not recorded, 2026-10-13
- **What happens:** policies generated from it `use HandlesAuthorization`, which only adds `allow()` and `deny()`. A policy that returns `bool` doesn't need it.
- **Affects:** "Return `bool`": drop the trait from such a policy.
- **Fixed when:** no policy in the project uses the trait.
