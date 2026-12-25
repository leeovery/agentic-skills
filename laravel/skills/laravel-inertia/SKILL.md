---
name: laravel-inertia
description: What an Inertia front end on Laravel's React starter kit adds to the react plugin - Wayfinder routes imported by name and never a URL built by hand, a Form posting to a route with the server's validation only, the app's own sign-up and reset, and the Laravel changes to the Vite config and package.json scripts. Use when setting up or changing an Inertia front end, its vite.config.ts or package.json scripts, a page, a form or a typed route.
---

# Laravel Inertia

An Inertia front end starts from Laravel's React starter kit: its Inertia 3 setup with `<Form>`, and Wayfinder, are the house's too. An Inertia front end also installs the react plugin (`npx agntc@latest add leeovery/agentic-skills/react`), which holds the toolchain, the components and `FormField`; this skill holds only what Laravel and Inertia add. The front end never spells a URL: it imports Wayfinder's routes by name, generated before every check and build, so a route the backend renames breaks the check rather than a page. A form posts to its route, and the server's validation is the only validation.

## Rules

### The kit and the toolchain

- **The starter kit's files are the baseline, react-tooling's settings go on top, and this skill's changes on top of both.** The kit wires Laravel, Inertia and Wayfinder into `vite.config.ts`, `tsconfig.json` and `package.json`, which react-tooling's config, written for a front end on its own, doesn't.
- **The source lives in `resources/js/`, not `src/`.** Every path and glob react-tooling and react-components write under `src/` takes `resources/js/` in its place: the test files' lint override, the `components/ui/**` override, and the tsconfig's `include` and `@/*` path. Tailwind's classes sort against `resources/css/app.css`. A glob left on `src/` matches nothing, so its rules stop applying without a word.
- **react-tooling's plugins join the kit's in its `lazyPlugins()`,** beside `laravel()`, `inertia()` and Wayfinder's, so a command that only reads the config, such as `vp check`, doesn't start them.
- **The `staged` block is [laravel-quality](../laravel-quality/SKILL.md)'s, Pint's line beside `vp fmt`'s.** react-tooling's has only the `vp fmt` line, so taken alone it stops PHP being formatted on commit.
- **Read [references/vite-config.md](references/vite-config.md)** when creating or changing `vite.config.ts`.

Read [references/known-issues.md](references/known-issues.md) when `vp check` fails on missing or stale routes.

### Typed routes

- **Routes are generated before every check and build.** `check` and `build` run `wayfinder:generate` first, so a renamed or removed route fails the type check. `vp dev` needs no step: Wayfinder's plugin regenerates as routes change.
- **Import routes by name, not by controller.** Generate with `--skip-actions` and `wayfinder({ actions: false })`, in place of the kit's actions and form variants; `order.store` is `import { store } from '@/routes/order'`. The route name is the contract [laravel-routing](../laravel-routing/SKILL.md) gives every endpoint; an action import follows the controller's class path, which moves when the class does.
- **No URL is built by hand.** `<Link href={show(order.ulid)}>`, `<Form action={store()}>`, `router.visit(index())`: each takes the route object, which carries the URL and the method. A template-literal URL type-checks whatever it says, so a renamed route breaks it only in the browser.

### Forms

- **A `<Form>` posts to its route, and the server's validation is the only validation.** `noValidate` on the `<Form>`, and no `required` attributes as the kit has: a failed form request redirects back and Inertia hands its messages to `errors`, keyed by field name, which each `FormField` takes as its `error`. Every error reads the same and comes from one place ([laravel-validation](../laravel-validation/SKILL.md)).
- **Sign-up and password reset are the app's own, not the kit's.** The kit's Fortify actions for them go; [laravel-auth](../laravel-auth/SKILL.md) owns the flows and their pages.

## Example

`package.json`:

```json
"scripts": {
    "dev": "vp dev",
    "build": "npm run routes && vp check --no-fmt --no-lint && vp build",
    "check": "npm run routes && vp check",
    "test": "vp test",
    "routes": "php artisan wayfinder:generate --skip-actions"
}
```

`OrderController::store()` on the web surface:

```php
public function store(CreateOrderRequest $request, CreateOrderAction $createOrderAction)
{
    $order = $createOrderAction(user(), CreateOrderDataTransformer::fromRequest($request));

    return to_route('order.show', $order);
}
```

`resources/js/pages/order/create.tsx`:

```tsx
import { Form, Head, Link } from '@inertiajs/react';

import { FormField } from '@/components/form-field';
import { Button } from '@/components/ui/button';
import { FieldGroup } from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { index, store } from '@/routes/order';

export default function CreateOrder() {
    return (
        <>
            <Head title="New order" />
            <Form action={store()} noValidate>
                {({ errors, processing }) => (
                    <FieldGroup>
                        <FormField name="reference" label="Reference" error={errors.reference}>
                            {(control) => <Input {...control} />}
                        </FormField>
                        <FormField
                            name="quantity"
                            label="Quantity"
                            error={errors.quantity}
                            description="Between 1 and 100."
                        >
                            {(control) => <Input {...control} type="number" min={1} max={100} />}
                        </FormField>
                        <Button type="submit" disabled={processing}>
                            Place order
                        </Button>
                    </FieldGroup>
                )}
            </Form>
            <Link href={index()}>Back to orders</Link>
        </>
    );
}
```

## Reach for these when the situation calls for it

**The project didn't start from the kit.** Take the kit's `vite.config.ts`, `tsconfig.json` and `package.json` as the baseline first, from [laravel/react-starter-kit](https://github.com/laravel/react-starter-kit), then apply react-tooling's settings and the changes above.

## Anti-patterns

- ❌ `` href={`/orders/${order.ulid}`} ``, or `import { store } from '@/actions/App/Http/Web/Controllers/OrderController'`.
- ❌ A `required` attribute on a control, standing in for the form request.
- ❌ react-tooling's `staged` block in place of laravel-quality's, with no `composer pint` line.
- ❌ A `src/` glob kept from react-tooling's config, or `resources/js/components/ui/*` left in the lint's or the formatter's `ignorePatterns`, as the kit has it.

## Related

- [laravel-controllers](../laravel-controllers/SKILL.md): the controller a page comes from
- [laravel-routing](../laravel-routing/SKILL.md): the route names Wayfinder imports by
- [laravel-validation](../laravel-validation/SKILL.md): the form request whose messages fill `errors`
- [laravel-auth](../laravel-auth/SKILL.md): sign-in, sign-up and password reset, and their pages
- [laravel-quality](../laravel-quality/SKILL.md): the `staged` block, Pint's line included
- [laravel-testing](../laravel-testing/SKILL.md): feature tests for each endpoint
