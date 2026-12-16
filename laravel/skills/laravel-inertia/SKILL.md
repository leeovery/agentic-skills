---
name: laravel-inertia
description: An Inertia 3 and React 19 front end in strict TypeScript, checked by Vite+ (Oxlint, oxfmt and TypeScript 7), with Wayfinder's generated routes, Inertia's Form through a FormField component, and shadcn's components left as generated. Use when setting up or changing an Inertia front end, its vite.config.ts or tsconfig.json, a page, a form, a typed route or a shadcn component.
---

# Laravel Inertia

A web surface on Inertia is a Laravel route file whose controllers return pages instead of JSON, and a React 19 front end in strict TypeScript under `resources/js`. One toolchain, Vite+, serves, builds, tests and checks it, from one `vite.config.ts`, so `vp check` is the only static check the front end needs. The front end never spells a URL: Wayfinder generates a typed function for every named route each time the code is checked, built or served, so a route the backend renames breaks the check rather than a page. Forms post through Inertia's `<Form>`, each control wired by one `FormField`, and shadcn's components stay as its registry writes them.

## Rules

- **Vite+ is the front end's toolchain.** `vp dev`, `vp build`, `vp test` and `vp check`, all configured in `vite.config.ts`. `vp check` runs oxfmt, type-aware Oxlint and the type check in one pass. The project is on TypeScript 7, the native compiler, and the check runs tsrs, Vite+'s port of it. There's no ESLint, Prettier or `tsc` script: TypeScript 6 was needed only for typescript-eslint, which Oxlint replaces.
- **The lint fails on anything it reports.** Correctness and suspicious categories as errors, type-aware rules and the type check on, `denyWarnings: true`. A warning that never fails the check is a warning nobody reads.
- **Testing-library's rules load through Oxlint's JS plugins, on test files only.** `jsPlugins` loads `eslint-plugin-testing-library`, and an override on `resources/js/**/*.test.{ts,tsx}` turns its rules on. Oxlint has no native set, and the rules mean nothing outside a test.
- **The React Compiler runs as its stable Babel plugin.** `babel({ presets: [reactCompilerPreset()] })` beside `react()`, from `@rolldown/plugin-babel`, `@vitejs/plugin-react` and `babel-plugin-react-compiler`. Plugin-react's native `compiler` option runs the Oxc port, which is still marked experimental.
- **Plugins sit inside `lazyPlugins()`.** `vp check` and `vp staged` then read the lint and format config without starting Laravel's or Wayfinder's plugin.
- **No `baseUrl` in `tsconfig.json`.** `paths` alone maps `@/*` to `resources/js/*`. tsrs doesn't support `baseUrl`.
- **Lint and format leave out `.agntc/**` and `.claude/**`.** agntc installs skills there, references included, and they aren't the project's source; linted, a reference's imports and idioms fail the check.
- **Read [references/vite-config.md](references/vite-config.md) and [references/tsconfig.md](references/tsconfig.md)** when creating `vite.config.ts` or `tsconfig.json`, or changing a lint rule, plugin or compiler option. Add a project's own rules to them; don't drop the strict flags.

### Typed routes

- **Wayfinder's routes are generated, gitignored and never committed.** `/resources/js/routes` and `/resources/js/wayfinder` go in `.gitignore`. Committed, the output carried controller line numbers and config routes, so it churned on unrelated changes, and nothing caught it going stale. Generated before every check, build and dev start, a renamed or removed route fails the type check.
- **Import routes by name, not by controller.** Generate with `--skip-actions` and `wayfinder({ actions: false })`; `order.store` is `import { store } from '@/routes/order'`. The route name is the contract [laravel-routing](../laravel-routing/SKILL.md) gives every endpoint; an action import follows the controller's class path, which moves when the class does.
- **No URL is built by hand.** `<Link href={show(order.ulid)}>`, `<Form action={store()}>`, `router.visit(index())`: each takes the route object, which carries the URL and the method. A template-literal URL type-checks whatever it says, so a renamed route breaks it only in the browser.

### Forms

- **Every form is Inertia 3's `<Form>`, posting to a Wayfinder route.** Its controls are uncontrolled and submitted by name, so there's no `useForm` state to keep in step with the inputs. The render prop gives `errors` and `processing`.
- **Each control sits in a `FormField`.** It takes the field's `name`, `label`, `error` and optional `description`, and hands its child the control's `id`, `name`, `aria-invalid` and `aria-describedby`. The label, the error and the description are wired once, so every control is labelled and announces its error, and no page repeats the wiring. Copy [references/form-field.md](references/form-field.md) when the project has none; it builds on shadcn's `field` component.
- **The server's validation is the only validation.** `noValidate` on the `<Form>`: a failed form request redirects back and Inertia hands its messages to `errors`, keyed by field name, so every error reads the same and comes from one place ([laravel-validation](../laravel-validation/SKILL.md)).

### shadcn

- **Vendored components stay as `shadcn add` writes them.** Never edit a file in `components/ui/`: an edited file breaks `shadcn add --overwrite`, and a move to a private registry. The look reaches them through the theme's CSS tokens; behaviour goes in a component of your own that wraps them, outside `ui/`, as `FormField` wraps `Field`. The one edit kept is one strict TypeScript can't compile without, since the type check still covers the folder.
- **A scoped lint override exempts `components/ui/**`.** It turns off only the rules shadcn's idiom trips, so the rest of the lint still runs on those files and every rule still holds everywhere else.

## Pages and redirects

| Endpoint | Returns |
|---|---|
| A page | `Inertia::render('order/show', [...])`: the name is the file's path under `resources/js/pages` |
| `store`, `update`, a transition | A redirect: `to_route('order.show', $order)` or `back()` |
| `destroy` | A redirect: `to_route('order.index')` |

- **A write never returns a page or JSON.** Inertia's middleware turns a 302 after `PUT`, `PATCH` or `DELETE` into a 303, so the browser follows it with a `GET`.
- **`createInertiaApp()` takes no `resolve`.** `@inertiajs/vite` finds the pages in `resources/js/pages` and writes the lookup for it.
- **A page's props are its component's typed parameter**, `export default function ResetPassword({ token }: { token: string })`. The rest of the controller follows [laravel-controllers](../laravel-controllers/SKILL.md).

## Example

`package.json`:

```json
"scripts": {
    "dev": "vp dev",
    "build": "npm run routes && vp check --no-fmt --no-lint && vp build",
    "check": "npm run routes && vp check",
    "test": "vp test",
    "routes": "php artisan wayfinder:generate --skip-actions"
},
"overrides": {
    "vite": "npm:@voidzero-dev/vite-plus-core@<version>"
}
```

`check` and `build` generate the routes themselves, because `vp check` reads the config without running Wayfinder's plugin; `build` type-checks before it bundles. `vp dev` needs no step: the plugin regenerates as routes change. The override gives every plugin that imports `vite` Vite+'s copy; `vp toolchain vite-plus-core` prints the version.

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

**A secret field should empty after a failed submit.** `resetOnError={['password']}` on the `<Form>` clears it and keeps the rest.

**A form must send a value nobody types,** such as a reset token. A hidden input inside the `<Form>`, `<input type="hidden" name="token" value={token} />`, submits with the rest.

**An error belongs to no form,** such as one a sign-in redirect flashed. Read it from the shared props: `usePage().props.errors.google`.

**The pages are sign-in, registration or password reset.** Fortify's views render as Inertia pages; [laravel-auth](../laravel-auth/SKILL.md) owns them.

## Anti-patterns

- ❌ An `eslint.config.js`, a `.prettierrc`, or a `tsc --noEmit` script.
- ❌ `react({ compiler: true })`.
- ❌ `"baseUrl": "."` in `tsconfig.json`.
- ❌ `resources/js/routes` committed, or missing from `.gitignore`.
- ❌ `` href={`/orders/${order.ulid}`} ``, or `import { store } from '@/actions/App/Http/Web/Controllers/OrderController'`.
- ❌ `const form = useForm({ reference: '' })` wired to inputs through `onChange`.
- ❌ A `<label htmlFor>`, `aria-describedby` or error `<p>` written by hand beside a control.
- ❌ A colour changed in `components/ui/button.tsx`, or a lint rule silenced inside a vendored file.
- ❌ A controller returning `Inertia::render()` after a write, or `response()->json()` to an Inertia request.

## Related

- [laravel-controllers](../laravel-controllers/SKILL.md): the controller a page comes from
- [laravel-routing](../laravel-routing/SKILL.md): the route names Wayfinder imports by
- [laravel-validation](../laravel-validation/SKILL.md): the form request whose messages fill `errors`
- [laravel-quality](../laravel-quality/SKILL.md): formatting on commit with `vp staged`
- [laravel-auth](../laravel-auth/SKILL.md): Fortify's views as Inertia pages
- [laravel-testing](../laravel-testing/SKILL.md): feature tests for each endpoint
