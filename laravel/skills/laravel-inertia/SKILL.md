---
name: laravel-inertia
description: The house's departures from Laravel's React starter kit, which an Inertia front end starts from - routes imported by name, every control in a FormField with the server's validation only, a stricter tsconfig and lint, and shadcn's components left as generated. Use when setting up or changing an Inertia front end, its vite.config.ts or tsconfig.json, a page, a form, a typed route or a shadcn component.
---

# Laravel Inertia

An Inertia front end starts from Laravel's React starter kit: its Vite+ toolchain, its Inertia 3 setup with `<Form>`, and Wayfinder are the house's too, and this skill holds only where the house departs from them. The front end never spells a URL: it imports Wayfinder's routes by name, generated before every check and build, so a route the backend renames breaks the check rather than a page. Every control is wired by one `FormField`, the server's validation is the only validation, the TypeScript and the lint are stricter than the kit's, and shadcn's components stay as its registry writes them.

## Rules

### Toolchain

- **`vp check` is the one static check.** `typeCheck: true` in the lint options runs the type check inside it, so the kit's `tsc --noEmit` script goes: format, lint and types pass or fail together.
- **Correctness and suspicious lint categories are errors, with the house's rules on top.** The kit sets neither, so its lint fails only on what someone thought to list.
- **Testing-library's rules run on test files only.** `jsPlugins` loads `eslint-plugin-testing-library`, and an override on `resources/js/**/*.test.{ts,tsx}` turns its rules on: they mean nothing outside a test.
- **The React Compiler runs as its stable Babel plugin, for now.** `babel({ presets: [reactCompilerPreset()] })` beside a plain `react()`, in place of the kit's `react({ compiler: true })`.
- **The tsconfig is stricter than the kit's.** Its `compilerOptions` add `noUncheckedIndexedAccess`, `exactOptionalPropertyTypes`, `noImplicitOverride`, `noFallthroughCasesInSwitch`, `verbatimModuleSyntax` and `erasableSyntaxOnly`, and its `include` adds `vite.config.ts`, so the config is type-checked too. A project's own options join them; none of them is dropped.
- **`printWidth` is 100**, over the kit's 80, so a JSX element with a few props stays on one line.
- **Lint and format leave out `.agntc/**` and `.claude/**`.** The skills installed there aren't the project's source.
- **Read [references/vite-config.md](references/vite-config.md)** when creating or changing `vite.config.ts`: a lint rule, a plugin or a compiler option.

Read [references/known-issues.md](references/known-issues.md) when the check, the lint or the React Compiler misbehaves.

### Typed routes

- **Routes are generated before every check and build.** `check` and `build` run `wayfinder:generate` first, so a renamed or removed route fails the type check. `vp dev` needs no step: Wayfinder's plugin regenerates as routes change.
- **Import routes by name, not by controller.** Generate with `--skip-actions` and `wayfinder({ actions: false })`, in place of the kit's actions and form variants; `order.store` is `import { store } from '@/routes/order'`. The route name is the contract [laravel-routing](../laravel-routing/SKILL.md) gives every endpoint; an action import follows the controller's class path, which moves when the class does.
- **No URL is built by hand.** `<Link href={show(order.ulid)}>`, `<Form action={store()}>`, `router.visit(index())`: each takes the route object, which carries the URL and the method. A template-literal URL type-checks whatever it says, so a renamed route breaks it only in the browser.

### Forms

- **Each control in a `<Form>` sits in a `FormField`.** It takes the field's `name`, `label`, `error`, an optional `description` and an optional `aside` beside the label, and hands its child the control's `id`, `name`, `aria-invalid` and `aria-describedby`. The label, the error and the description are wired once, so every control is labelled and announces its error, and no page repeats the wiring the kit writes by hand. Copy [references/form-field.md](references/form-field.md) when the project has none; it builds on shadcn's `field` component.
- **The server's validation is the only validation.** `noValidate` on the `<Form>`, and no `required` attributes as the kit has: a failed form request redirects back and Inertia hands its messages to `errors`, keyed by field name, so every error reads the same and comes from one place ([laravel-validation](../laravel-validation/SKILL.md)).
- **Sign-up and password reset are the app's own, not the kit's.** The kit's Fortify actions for them go; [laravel-auth](../laravel-auth/SKILL.md) owns the flows and their pages.

### shadcn

- **Vendored components stay as `shadcn add` writes them.** Never edit a file in `components/ui/`: an edited file breaks `shadcn add --overwrite`, and a move to a private registry. The look reaches them through the theme's CSS tokens; behaviour goes in a component of your own that wraps them, outside `ui/`, as `FormField` wraps `Field`. The one edit kept is one strict TypeScript can't compile without, since the type check still covers the folder.
- **`components/ui/**` is linted under a scoped override, and the formatter ignores it.** The kit leaves the folder out of the lint; the override turns off only the rules shadcn's idiom trips, so every other rule still runs there. The formatter never rewrites what shadcn wrote.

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

`build` type-checks before it bundles.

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

**The project didn't start from the kit.** Take the kit's `vite.config.ts`, `tsconfig.json` and `package.json` as the baseline first, from [laravel/react-starter-kit](https://github.com/laravel/react-starter-kit), then apply the departures above.

## Anti-patterns

- ❌ An `eslint.config.js`, a `.prettierrc`, or a `tsc --noEmit` script.
- ❌ `` href={`/orders/${order.ulid}`} ``, or `import { store } from '@/actions/App/Http/Web/Controllers/OrderController'`.
- ❌ A `<label htmlFor>`, `aria-describedby` or error `<p>` written by hand beside a control.
- ❌ A `required` attribute on a control, standing in for the form request.
- ❌ `resources/js/components/ui/*` in the lint's `ignorePatterns`, as the kit has it.
- ❌ A colour changed in `components/ui/button.tsx`, or a lint rule silenced inside a vendored file.

## Related

- [laravel-controllers](../laravel-controllers/SKILL.md): the controller a page comes from
- [laravel-routing](../laravel-routing/SKILL.md): the route names Wayfinder imports by
- [laravel-validation](../laravel-validation/SKILL.md): the form request whose messages fill `errors`
- [laravel-auth](../laravel-auth/SKILL.md): sign-in, sign-up and password reset, and their pages
- [laravel-quality](../laravel-quality/SKILL.md): formatting on commit with `vp staged`
- [laravel-testing](../laravel-testing/SKILL.md): feature tests for each endpoint
