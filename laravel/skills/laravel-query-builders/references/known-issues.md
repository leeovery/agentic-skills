# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## `#[UseEloquentBuilder]` needs Laravel 12.19

- **Seen:** laravel/framework below 12.19, 2026-10-13
- **What happens:** the attribute doesn't exist, so the model keeps returning the base `Builder`. Override the method instead, leaving `$query` untyped: the parent's parameter is untyped, and PHP rejects a narrower type in an override.

  ```php
  public function newEloquentBuilder($query): OrderBuilder
  {
      return new OrderBuilder($query);
  }
  ```

- **Affects:** "Register it with `#[UseEloquentBuilder(OrderBuilder::class)]` on the model"
- **Fixed when:** the project is on Laravel 12.19 or later
