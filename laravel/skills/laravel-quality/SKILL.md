---
name: laravel-quality
description: Pint, Rector, Larastan at level 8, Pest type coverage and architecture tests guard quality, and Vite+ formats each commit; strict types and return types everywhere but controllers. Use when setting up or running these tools, typing code, configuring Larastan or the commit hook, adding architecture tests, or when Pest, Rector, PHPStan or Larastan misbehaves.
---

# Laravel Quality

Five tools keep a codebase consistent: Pint formats it, Rector refactors and upgrades it, Larastan checks its types, Pest type coverage reports what's untyped, and architecture tests hold the rules a reviewer skims past. Write code that already satisfies them, so running them changes nothing.

## Rules

- **`declare(strict_types=1)` in every PHP file.** App code, tests, config, migrations, routes. Pint's `declare_strict_types` adds it, but write it yourself so a file is right before Pint runs. Strict mode turns a silently coerced scalar into a `TypeError` at the call.
- **A return type on every method, function and closure, `void` included, except controller methods.** Controller methods omit them (see [laravel-controllers](../laravel-controllers/SKILL.md)). Type coverage counts every missing one.
- **Type every parameter and property.** Nullable is `?Order`, never `Order|null`.
- **Generics go in PHPDoc, only where a native type can't say it.** `/** @var Collection<int, OrderLineData> */` above a promoted property, `@return Collection<int, Order>`, `array<string, mixed>`. Never `Order[]`. Don't repeat a native type in a docblock: Rector's dead-code set deletes it.
- **One house pint.json**, [references/pint.json](references/pint.json). Every project formats the same way, so code moves between them without a style diff. Read it when creating or changing a project's Pint config; don't add per-project rules.
- **Rector is run by hand, not on commit.** It rewrites logic, so its diff gets reviewed: `composer rector-dry` to review, `composer rector` to apply, then `composer pint`. Read [references/rector.php](references/rector.php), written for Rector 2.9, when creating or updating the config, and point `withPaths()` at the project's source roots. It names no versions: Rector takes PHP's from `require.php` in `composer.json` and Laravel's from what's installed, so an upgrade needs no change to it. Most of its skips are rules that change what the code does, each with its reason, so a project adds to them and takes none out. Rector reads the code and not what reaches it another way, so read the diff for that. One case no skip covers is a property handed to a function by reference: Rector makes it `readonly`, and the call fails when it runs, though PHPStan passes it.
- **Larastan at level 8, with no baseline, never above it.** Agents write most of the code, and static analysis catches what a reviewer skims past. Above 8 the checks are on `mixed`, which Laravel returns almost everywhere, so they're satisfied only by round trips like `$request->string('name')->value()`, casts, or docblocks and asserts written for the tool. A new project starts at 8; an existing one without Larastan starts at 5 and climbs to 8. The config is [below](#larastan).
- **Fix what Larastan reports in the code, never by writing worse code for it.** A real type, a generic, a null check. Never a `@phpstan-ignore` comment, a `@property` docblock written to quiet it, or a baseline. The one ignore is in the config, for controllers' missing return types, which the house leaves off.
- **Format on commit, nothing else.** Vite+'s `vp staged` formats the staged files: Pint on staged PHP, leaving out Blade, which Pint doesn't format, and oxfmt on the front end's ([laravel-inertia](../laravel-inertia/SKILL.md)). Pint is handed the staged paths, so it formats exactly what's committed and no commit carries style noise. The test suite and Larastan run on demand, not as commit hooks.
- **Architecture tests hold the general rules.** `tests/Architecture/GeneralTest.php` applies Pest's `php` and `security` presets, and bans `dd`. Service providers are exempt from the `php` preset: that's where local Ray debugging is wired (see [laravel-providers](../laravel-providers/SKILL.md)).
- **A rule a test can pin carries its test, in the skill that owns the rule.** `resolve()` over `app()` in [laravel-architecture](../laravel-architecture/SKILL.md), `env()` only in config in [laravel-providers](../laravel-providers/SKILL.md), an action's shape in [laravel-actions](../laravel-actions/SKILL.md), no route closures in [laravel-routing](../laravel-routing/SKILL.md), no `down()` in [laravel-database](../laravel-database/SKILL.md). Each sits in its own file in `tests/Architecture/`.
- **Framework glue is excluded from coverage.** Service providers and console commands carry a class-level `@codeCoverageIgnore` docblock, so coverage measures the code that holds logic.
- **No coverage or type-coverage minimum.** Both are reports to read, not gates: no `--min`.

Read [references/known-issues.md](references/known-issues.md) before running Rector, or when a Pest arch expectation, `->throws()`, PHPStan or Larastan misbehaves.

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

Add `larastan/larastan` and a `phpstan.neon`:

```neon
includes:
    - vendor/larastan/larastan/extension.neon

parameters:
    level: 8
    # Without this, a date, enum or value object a model casts is read as a string.
    parseModelCastsMethod: true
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

## Write it the way the tools would

| Tool and rule | Write |
|---|---|
| Pint `global_namespace_import`, `fully_qualified_strict_types` | Import every class, function and constant. No inline `\Foo\Bar`, no `\strlen()`. |
| Pint `strict_comparison` | `===` and `!==`. Write them yourself: Pint's rewrite of `==` can change behaviour. |
| Pint `no_useless_else`, `no_superfluous_elseif`; Rector's early-return rules | Return or throw early; no `else` after either. |
| Rector `InlineConstructorDefaultToPropertyRector` | A default value on the property declaration, not assigned in the constructor. |
| Pint `protected_to_private` | `private` unless a subclass needs the member. |
| Pint `ordered_class_elements` | Traits, enum cases, constants, properties, constructor, destructor, magic methods, abstract methods, then methods. Constants, properties and methods each run public → protected → private, static methods first. |
| Pint `self_accessor` | `self` inside a class, not its own name. |
| Pint `explicit_string_variable` | `"Order {$order->id}"`: braces around every interpolated variable. |
| Pint `mb_str_functions`, `modernize_types_casting`, `array_push` | `mb_strlen()`, `(int) $value`, `$items[] = $item`. |
| Pint `date_time_immutable` | `DateTimeImmutable`, never `DateTime`. |
| Rector skips `AddOverrideAttributeToOverriddenPropertiesRector` | No `#[\Override]`, on a property or a method. |
| Rector skips `MakeModelAttributesAndScopesProtectedRector` | Accessors stay `public` ([laravel-models](../laravel-models/SKILL.md)). |
| Rector skips `DispatchToHelperFunctionsRector` | `ExpireOrderJob::dispatch($order)`, not `dispatch(new ExpireOrderJob($order))`. |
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

**A project convention of its own keeps drifting.** Pin it with an arch test, one expectation per test, as [laravel-actions](../laravel-actions/SKILL.md) does for an action's shape. Pest's arch expectations can check more or less than they read; the known issues list where.

## Anti-patterns

- ❌ `level: 9`, `level: 10` or `level: max`, or a `phpstan-baseline.neon`, or `@phpstan-ignore` to quiet an error.
- ❌ lint-staged or Husky beside Vite+'s `vp staged`, or `composer pint-dirty` as the hook: it formats changes outside the commit too.
- ❌ `--coverage --min=80`, or any coverage gate.
- ❌ An arch test for strict types: Pint already adds the declaration.
- ❌ `public function find(int $id): Order|null`, or `@var Order[]`.

## Related

- [laravel-controllers](../laravel-controllers/SKILL.md): controller methods omit return types
- [laravel-providers](../laravel-providers/SKILL.md): Ray debugging, model defaults and `CarbonImmutable` dates
- [laravel-testing](../laravel-testing/SKILL.md): test style and helpers
- [laravel-inertia](../laravel-inertia/SKILL.md): the Laravel changes to the front end's Vite config
- [laravel-database](../laravel-database/SKILL.md): the `down()` architecture test
