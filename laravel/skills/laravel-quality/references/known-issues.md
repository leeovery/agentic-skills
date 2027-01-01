# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

These are the test tools' quirks for every Laravel skill: the skills that pin a rule with an arch test, assert a throw, or run Larastan point here.

## `->throws()` evaluates its arguments before the app boots

- **Seen:** pestphp/pest v5.4.0, 2026-12-16
- **What happens:** `->throws()`'s arguments run as the test file loads, before the app boots, so a message built with `__()` has no translator to call and the file fails to load.
- **Affects:** laravel-testing's "A failure is `->throws()`": a translated message is asserted with `expect(fn () => …)->toThrow()` instead.
- **Fixed when:** `->throws()` takes a closure for its message, or a `__()` message in it loads.

## `classes()` and `ignoring()` scope one expectation in a chain

- **Seen:** pestphp/pest, version not recorded, 2026-10-13
- **What happens:** `classes()` leaves out traits, interfaces and enums. In a chain, `classes()` filters only the next expectation and `ignoring()` only the one before it, so the others silently check more than they read.
- **Affects:** "A project convention of its own keeps drifting": one expectation per arch test.
- **Fixed when:** a chained expectation after `classes()` skips a trait, and `ignoring()` applies to the whole chain.

## `toHaveMethod()` counts inherited methods and has no wildcard

- **Seen:** pestphp/pest, version not recorded, 2026-10-13; still so in v5.4.0 (source read 2026-12-16)
- **What happens:** `toHaveMethod()` and `toBeInvokable()` use `ReflectionClass::hasMethod()`. `expect('App\Models')->toHaveMethod('newEloquentBuilder')` passes because every model inherits it, and `->not->toHaveMethod('scope*')` passes because `*` is taken literally.
- **Affects:** arch tests that pin a model's or an action's shape.
- **Fixed when:** a method only a parent declares fails `toHaveMethod()`, or a pattern matches.

## `toOnlyBeUsedIn()` reads one argument

- **Seen:** pestphp/pest, version not recorded, 2026-10-13; still so in v5.4.0 (source read 2026-12-16)
- **What happens:** `->toOnlyBeUsedIn('App\Http', 'App\Jobs')` checks only `App\Http`; the second argument is ignored. Pass an array.
- **Affects:** arch tests that limit where a class is used.
- **Fixed when:** the method takes variadic targets.

## PHPStan 2 refuses removed parameters

- **Seen:** phpstan/phpstan 2, 2026-10-13
- **What happens:** `checkMissingIterableValueType` and `checkGenericClassInNonGenericObjectType` in `phpstan.neon` make PHPStan refuse the config.
- **Affects:** the `phpstan.neon` in "Larastan", copied into an older project.
- **Fixed when:** no project's config carries them, or a PHPStan release accepts them again.

## Larastan's old include path

- **Seen:** larastan/larastan 3, 2026-10-13
- **What happens:** `includes: vendor/nunomaduro/larastan/extension.neon`, from before the package's rename, aborts PHPStan before it analyses anything. The path is `vendor/larastan/larastan/extension.neon`.
- **Affects:** the `phpstan.neon` in "Larastan", in a project upgraded from an old Larastan.
- **Fixed when:** no project's config carries the old path.

## A `match` with no `default` needs `@throws UnhandledMatchError`

- **Seen:** phpstan/phpstan 2.4.0, larastan/larastan v3.16.0, 2026-12-16
- **What happens:** at level 8, PHPStan reports a `match` with no `default` arm, whose subject can hold a value no arm lists, as unhandled. `@throws UnhandledMatchError` on the method tells it the miss is meant.
- **Affects:** laravel-database's `DatabaseSeeder` shape, whose environment `match` has no `default`.
- **Fixed when:** `DatabaseSeeder::run()` passes level 8 without the `@throws`.

## `not->toUse('App')` passes when nothing in `App\` autoloads

- **Seen:** pestphp/pest, version not recorded, 2026-10-13
- **What happens:** in a package, where no `App\` class autoloads, `expect('Vendor\Package')->not->toUse('App')` finds no `App` namespace to check against and passes whatever the package uses.
- **Affects:** laravel-packages: a package's independence from the app isn't pinned with this test.
- **Fixed when:** the expectation fails for a package class that references an `App\` class that doesn't exist.

## Rector says nothing needs changing, after its config has changed

- **Seen:** rector/rector 2.9.4, 2027-01-01
- **What happens:** the cache of files with nothing to change is shared between configs. Under a changed config, or another one, those files are passed over and the run reports no changes.
- **Affects:** "Rector is run by hand": run it once with `--clear-cache` after any change to `rector.php`.
- **Fixed when:** a rule added to the config finds its changes without `--clear-cache`.

## Rector stops at `value(...)`

- **Seen:** driftingly/rector-laravel 2.7.3, 2027-01-01
- **What happens:** `RemoveRedundantValueCallsRector` fails an assertion on `value` passed as a first-class callable, and the whole file is left unchanged. Every other file is still changed, so the run looks fine unless its errors are read.
- **Affects:** the skip in `rector.php`.
- **Fixed when:** a file with `array_map(value(...), $items)` in it passes with the rule on.
