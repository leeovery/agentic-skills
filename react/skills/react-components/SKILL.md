---
name: react-components
description: How a React app keeps shadcn's components and wires its forms - components left as shadcn add writes them, behaviour in wrappers of the app's own outside components/ui, that folder linted under a scoped override and never formatted, and every form control inside one FormField. Use when adding or changing a shadcn component or a component that wraps one, building a form or a form control, or changing the lint or format rules for components/ui.
---

# React Components

A React app takes its components from shadcn's registry and keeps them as the registry writes them. The look reaches them through the theme's CSS tokens, and behaviour goes in components of the app's own that wrap them. The wrapper every form uses is `FormField`: each control sits in one, so its label, error and description are wired once.

## Rules

### shadcn

- **Vendored components stay as `shadcn add` writes them.** Never edit a file in `components/ui/`: an edited file breaks `shadcn add --overwrite`, and a move to a private registry. The look reaches them through the theme's CSS tokens. The one edit kept is one strict TypeScript can't compile without, since the type check still covers the folder.
- **Behaviour goes in a component of your own that wraps one, outside `ui/`**, as `FormField` wraps `Field`. The registry's files stay untouched, and the behaviour lives in the app's code, where it's tested and changed like the rest.
- **`components/ui/**` is linted under a scoped override, and the formatter ignores it.** The override turns off only the rules shadcn's idiom trips, so every other rule still runs there; leaving the folder out of the lint would turn them all off. The formatter never rewrites what shadcn wrote.

Read [references/known-issues.md](references/known-issues.md) when a lint rule fires in `components/ui/`, or to check whether one in the override can go back on.

### Forms

- **Every form control sits in a `FormField`.** It takes the field's `name`, `label`, `error`, an optional `description` and an optional `aside` beside the label, and hands its child the control's `id`, `name`, `aria-invalid` and `aria-describedby`. The label, the error and the description are wired once, so every control is labelled and announces its error, and no form repeats the wiring. Copy [references/form-field.md](references/form-field.md) when the project has none; it builds on shadcn's `field` component.

## Example

`vite.config.ts`, merged into the lint and format config:

```ts
lint: {
    overrides: [
        {
            // shadcn's components stay as its registry writes them, so the rules its idiom trips are off here.
            files: ['src/components/ui/**'],
            rules: {
                'jsx-a11y/label-has-associated-control': 'off',
                'jsx-a11y/prefer-tag-over-role': 'off',
                'react/no-array-index-key': 'off',
                'react/only-export-components': 'off',
            },
        },
    ],
},
fmt: {
    ignorePatterns: ['src/components/ui/**'],
},
```

A form's fields, whatever submits them and wherever their errors come from:

```tsx
import { FormField } from '@/components/form-field';
import { FieldGroup } from '@/components/ui/field';
import { Input } from '@/components/ui/input';

type OrderErrors = Partial<Record<'reference' | 'quantity', string>>;

export function OrderFields({ errors }: { errors: OrderErrors }) {
    return (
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
        </FieldGroup>
    );
}
```

## Reach for these when the situation calls for it

**A field needs something beside its label**, such as a link to reset a password. Pass it as `aside`, and `FormField` sets it opposite the label.

**A shadcn update trips a rule in `components/ui/`.** Turn the rule off in the folder's override, not with a comment in the file, and add it to the known issues with the versions seen.

## Anti-patterns

- ❌ A colour changed in `components/ui/button.tsx`, or a lint rule silenced inside a vendored file.
- ❌ A component of the app's own written into `components/ui/`.
- ❌ `src/components/ui/**` in the lint's `ignorePatterns`.
- ❌ A `<label htmlFor>`, `aria-describedby` or error `<p>` written by hand beside a control.

## Related

- [react-tooling](../react-tooling/SKILL.md): the lint, format and type check the override sits in
