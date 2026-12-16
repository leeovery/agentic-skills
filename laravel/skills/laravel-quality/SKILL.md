---
name: laravel-quality
description: Pint, Rector, Larastan at level 8, Pest type coverage and architecture tests guard quality, and Vite+ formats each commit; strict types and return types everywhere but controllers. Use when setting up or running these tools, typing code, configuring Larastan or the commit hook, or adding architecture tests.
---

# Laravel Quality

Five tools keep a codebase consistent: Pint formats it, Rector refactors and upgrades it, Larastan checks its types, Pest type coverage reports what's untyped, and architecture tests hold the rules a reviewer skims past. Write code that already satisfies them, so running them changes nothing.

## Rules

- **`declare(strict_types=1)` in every PHP file.** App code, tests, config, migrations, routes. Pint's `declare_strict_types` adds it, but write it yourself so a file is right before Pint runs. Strict mode turns a silently coerced scalar into a `TypeError` at the call.
- **A return type on every method, function and closure, `void` included, except controller methods.** Controller methods omit them (see [laravel-controllers](../laravel-controllers/SKILL.md)). Type coverage counts every missing one.
- **Type every parameter and property.** Nullable is `?Order`, never `Order|null`.
- **Generics go in PHPDoc, only where a native type can't say it.** `/** @var Collection<int, OrderLineData> */` above a promoted property, `@return Collection<int, Order>`, `array<string, mixed>`. Never `Order[]`. Don't repeat a native type in a docblock: Rector's dead-code set deletes it.
- **One house pint.json**, [references/pint.json](references/pint.json). Every project formats the same way, so code moves between them without a style diff. Read it when creating or changing a project's Pint config; don't add per-project rules.
- **Rector is run by hand, not on commit.** It rewrites logic, so its diff gets reviewed: `composer rector-dry` to review, `composer rector` to apply, then `composer pint`. Read [references/rector.php](references/rector.php) when creating the config or upgrading PHP or Laravel; bump `LevelSetList::UP_TO_PHP_84` and `LaravelSetList::LARAVEL_120` to the project's versions, and point `withPaths()` at the project's source roots.
- **Larastan at level 8, with no baseline, never above it.** Agents write most of the code, and static analysis catches what a reviewer skims past. Level 8 holds the checks that find real bugs: missing types, unions, and nullability, such as a method called on something that may be null. Levels 9 and 10 check only `mixed`, and Laravel returns `mixed` almost everywhere (request input, `config()`, the cache, decoded JSON), so they're satisfied only by round trips like `$request->string('name')->value()`, casts, or docblocks and asserts written for the tool. A new project starts at 8; an existing one without Larastan starts at 5 and climbs to 8. The config is [below](#larastan).
- **Fix what Larastan reports in the code, never by writing worse code for it.** A real type, a generic, a null check. Never a `@phpstan-ignore` comment, a `@property` docblock written to quiet it, or a baseline. The one ignore is in the config, for controllers' missing return types, which the house leaves off.
- **Format on commit, nothing else.** Vite+'s `vp staged` formats the staged files: Pint on staged PHP, leaving out Blade, which Pint doesn't format, and oxfmt on the front end's ([laravel-inertia](../laravel-inertia/SKILL.md)). Pint is handed the staged paths, so it formats exactly what's committed and no commit carries style noise. The test suite and Larastan run on demand, not as commit hooks.
- **Architecture tests hold the general rules.** `tests/Architecture/GeneralTest.php` applies Pest's `php` preset (`dump`, `ray`, `var_dump`, `echo`, `print_r` and the like) and `security` preset (`md5`, `rand`, `uniqid`, `unserialize`, `eval` and the like), and bans `dd`. Service providers are exempt from the `php` preset: that's where local Ray debugging is wired (see [laravel-providers](../laravel-providers/SKILL.md)).
- **A rule a test can pin carries its test, in the skill that owns the rule.** `resolve()` over `app()` in [laravel-architecture](../laravel-architecture/SKILL.md), `env()` only in config in [laravel-providers](../laravel-providers/SKILL.md), an action's shape in [laravel-actions](../laravel-actions/SKILL.md), no route closures in [laravel-routing](../laravel-routing/SKILL.md), no `down()` in [laravel-database](../laravel-database/SKILL.md). Each sits in its own file in `tests/Architecture/`.
- **Framework glue is excluded from coverage.** Service providers and console commands carry a class-level `@codeCoverageIgnore` docblock, so coverage measures the code that holds logic.
- **No coverage or type-coverage minimum.** Both are reports to read, not gates: no `--min`.

## Example

`tests/Architecture/GeneralTest.php`:

```php
<?php

declare(strict_types=1);

arch('will not use debugging or legacy php functions')
    ->preset()
    ->php()
    ->ignoring('App\Providers');

arch('will not use insecure php functions')
    ->preset()
    ->security();

test('will not use dd')
    ->expect('dd')
    ->not->toBeUsed();
```

A preset needs `arch()`; every other test is a `test()`.

## Larastan

`phpstan/phpstan` is already installed, because Rector and the type-coverage plugin need it. Add `larastan/larastan` and a `phpstan.neon`:

```neon
includes:
    - vendor/larastan/larastan/extension.neon

parameters:
    level: 8
    paths:
        - app
        - bootstrap/app.php
        - config
        - database
        - routes
    ignoreErrors:
        # Controller methods declare no return type: see laravel-controllers.
        -
            identifier: missingType.return
            path: app/Http/*/Controllers/*
```

On an existing project, `level: 5` to start; raise it a level at a time to 8.

## Write it the way the tools would

| Tool and rule | Write |
|---|---|
| Pint `global_namespace_import`, `fully_qualified_strict_types` | Import every class, function and constant. No inline `\Foo\Bar`, no `\strlen()`. |
| Rector `LARAVEL_FACADE_ALIASES_TO_FULL_NAMES` | Facades from `Illuminate\Support\Facades\…`, never the root alias `\DB`. |
| Pint `strict_comparison` | `===` and `!==`. Write them yourself: Pint's rewrite of `==` can change behaviour. |
| Pint `no_useless_else`, `no_superfluous_elseif`; Rector `earlyReturn` | Return or throw early; no `else` after either. |
| Rector `deadCode` | No unused private methods, properties, parameters or variables. |
| Rector `InlineConstructorDefaultToPropertyRector` | A default value on the property declaration, not assigned in the constructor. |
| Pint `protected_to_private` | `private` unless a subclass needs the member. |
| Pint `ordered_class_elements` | Traits, enum cases, constants, properties, constructor, destructor, magic methods, abstract methods, then methods. Constants, properties and methods each run public → protected → private, static methods first. |
| Pint `self_accessor` | `self` inside a class, not its own name. |
| Pint `explicit_string_variable` | `"Order {$order->id}"`: braces around every interpolated variable. |
| Pint `mb_str_functions`, `modernize_types_casting`, `array_push` | `mb_strlen()`, `(int) $value`, `$items[] = $item`. |
| Pint `date_time_immutable` | `DateTimeImmutable`, never `DateTime`. |
| Rector skips `AddOverrideAttributeToOverriddenMethodsRector` | No `#[\Override]`. |
| Rector skips `ClosureToArrowFunctionRector` | An arrow function or a closure, whichever reads better; neither is forced. |

## Composer scripts

```json
"scripts": {
    "pint": "./vendor/bin/pint --parallel",
    "pint-dirty": "./vendor/bin/pint --dirty --parallel",
    "pint-sniff": "./vendor/bin/pint --test --parallel",
    "rector": "./vendor/bin/rector",
    "rector-dry": "./vendor/bin/rector --dry-run",
    "phpstan": "./vendor/bin/phpstan analyse --no-progress",
    "pest": ["Composer\\Config::disableProcessTimeout", "./vendor/bin/pest --compact"],
    "pest-dirty": ["Composer\\Config::disableProcessTimeout", "./vendor/bin/pest --dirty --compact"],
    "pest-parallel": ["Composer\\Config::disableProcessTimeout", "./vendor/bin/pest --parallel"],
    "pest-coverage": ["Composer\\Config::disableProcessTimeout", "./vendor/bin/pest --coverage"],
    "pest-type-coverage": ["Composer\\Config::disableProcessTimeout", "./vendor/bin/pest --type-coverage"]
}
```

And in `vite.config.ts`, inside Vite+'s `defineConfig()`:

```ts
staged: {
    '!(*.blade).php': 'composer pint',
    '*.{css,js,json,jsx,ts,tsx}': 'vp fmt --no-error-on-unmatched-pattern',
},
```

## Reach for these when the situation calls for it

**A project convention of its own keeps drifting.** Pin it with an arch test, one expectation per test, as [laravel-actions](../laravel-actions/SKILL.md) does for an action's shape. `classes()` leaves out traits, interfaces and enums. In a chain, `classes()` filters only the next expectation and `ignoring()` only the one before it, so chained expectations silently check more than you meant. `toHaveMethod()` and `toBeInvokable()` use `ReflectionClass::hasMethod()`: inherited methods count, and there's no wildcard. `toOnlyBeUsedIn()` takes one string or array.

## Anti-patterns

- ❌ `expect('App\Models')->toHaveMethod('newEloquentBuilder')`: every model inherits it, so it always passes.
- ❌ `->not->toHaveMethod('scope*')`: there's no wildcard, so it always passes.
- ❌ `->toOnlyBeUsedIn('App\Http', 'App\Jobs')`: only the first argument counts. Pass an array.
- ❌ `checkMissingIterableValueType` or `checkGenericClassInNonGenericObjectType` in `phpstan.neon`: PHPStan 2 removed both and refuses the config.
- ❌ `includes: vendor/nunomaduro/larastan/extension.neon`: Larastan 3 lives at `vendor/larastan/larastan`. The old path aborts PHPStan before it analyses anything.
- ❌ `level: 9`, `level: 10` or `level: max`, or a `phpstan-baseline.neon`, or `@phpstan-ignore` to quiet an error.
- ❌ lint-staged or Husky beside Vite+'s `vp staged`, or `composer pint-dirty` as the hook: it formats changes outside the commit too.
- ❌ `--coverage --min=80`, or any coverage gate.
- ❌ An arch test for strict types: Pint already adds the declaration.
- ❌ `public function find(int $id): Order|null`, or `@var Order[]`.

## Related

- [laravel-controllers](../laravel-controllers/SKILL.md): controller methods omit return types
- [laravel-providers](../laravel-providers/SKILL.md): Ray debugging, model defaults and `CarbonImmutable` dates
- [laravel-testing](../laravel-testing/SKILL.md): test style and helpers
- [laravel-inertia](../laravel-inertia/SKILL.md): the front end's lint, format and type check
- [laravel-database](../laravel-database/SKILL.md): the `down()` architecture test
