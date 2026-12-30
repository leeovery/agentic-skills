---
name: react-components
description: How a React app shapes its components, owns its shadcn ones and wires its forms - each component small and doing one job, its state in hooks and its working out in plain functions, components copied in by shadcn add and restyled in place, every themeable value a token, nothing about the product inside components/ui, shadcn's later changes taken by hand, Tailwind classes held to the design's tokens, and every form control inside one FormField. Use when writing a screen, a component or a hook, when one grows long or takes on a second job, when adding, restyling or updating a shadcn component or a component that wraps one, building a form or a form control, setting up the app's Tailwind stylesheet, cn or content security policy, or changing the lint or format rules for components/ui.
---

# React Components

A React component does one job and is small enough to read whole. Front-end code drifts from that sooner than most, because the next feature always fits in the component that's already open, so the rules below say when to split and where each piece goes.

The app takes its base components from shadcn's registry and owns them from then on. They're restyled in place, in `components/ui/`, until they match the design, and the theme's CSS tokens carry every value a theme would change. What a component does for the product goes in components of the app's own that wrap them. The wrapper every form uses is `FormField`: each control sits in one, so its label, error and description are wired once.

## Rules

### Shape

- **A component does one job, in a file of its own named for it.** A screen lays out its parts and hands each what it needs, and how a part works stays in the part. A small piece that only one component draws may sit beside it in the same file.
- **State lives in the part that uses it,** and moves up only as far as the parts that share it. State a screen holds for one of its parts is a sign that part isn't yet its own component.
- **State that changes together is a hook, named for what it holds,** such as `useTicked`, so the component reads as what it draws.
- **Flags that stand for one state are one state, with names.** `isAsking`, `isSending` and `hasFailed` allow combinations that can't happen; a union of named states doesn't.
- **What's worked out from values is a plain function in a module of its own:** filtering, sums, wording. It's tested with values, and nothing is rendered.
- **Split before the second job goes in, never after.** The signs: a comment heading a section of the markup, state that only some of the markup reads, a prop that switches what the component draws. Length is a sign too, never the place to cut: a part that has to be handed most of its parent's state isn't a job of its own.
- **Tests split with what they test.** Each part has its own test file, and the screen's covers only how the parts work together.

Read [references/component-shape.md](references/component-shape.md) before writing a screen, or splitting a component that has grown: a worked example, with each piece in its file.

### shadcn

- **The app owns what's in `components/ui/`.** `shadcn add` copies a component in, and it's restyled there to match the design. Tokens alone can't do it, because shadcn writes control heights, radii and the focus ring into its classes, and a wrapper that fights those classes never reaches a select's or a menu's inner parts.
- **Every themeable value is a token:** colours, the font, control heights, the radius for each role and the focus edge. Each is a CSS variable made a utility by Tailwind's `@theme`, and a component names the utility, never the value. The look then changes in one place, and the components can move to another project that sets its own.
- **A component's names are the design's,** one for one: its own name, its props and their values. The design plugin's design-principles skill holds the house's list. shadcn's differ in places, such as a button's `default` for `primary`, so they're changed when the component comes in, and the type check finds what still uses the old ones.
- **Nothing in `components/ui/` knows about the product:** no routes, no imports from the page framework, no app data, no business logic. Behaviour that needs any of those goes in a component of the app's own, outside `ui/`, that wraps one, as `FormField` wraps `Field`. That's what lets the folder move to another project whole.
- **shadcn runs on the UI SDK base,** from `shadcn init -b ui-sdk`: it holds the keyboard, focus and accessibility behaviour under the components, so restyling one never touches how it works. While the UI SDK is in beta, its packages are pinned to an exact version and upgraded one release at a time.
- **shadcn's later changes are taken by hand.** From a clean tree, run `shadcn add <component> --overwrite`, format, and read `git diff`. Each hunk is either the app's own restyling undone, which goes back, or shadcn's change, which is weighed on its merits.
- **`components/ui/**` is linted and formatted like the rest of the app,** because it's the app's code. An override on the folder turns off only the rules shadcn's idiom trips as it arrives, and a rule goes back on once nothing there trips it.

Read [references/known-issues.md](references/known-issues.md) when a lint rule fires in `components/ui/`, to check whether one in the override can go back on, when adding an `Alert`, before running `shadcn add` where nobody can answer it, or before reading `shadcn add --diff`.

### Stylesheet and classes

- **`@layer ui-sdk;` is the stylesheet's first line.** The UI SDK adds that layer as its parts are first used, and a layer named last beats every utility.
- **Under a content security policy with no inline styles, the page's head has the UI SDK's `csp-nonce` tag:** `<meta property="csp-nonce" nonce="..." />` with the policy's nonce where it has one, and `<meta property="csp-nonce" />` where it has none, which has the UI SDK add its styles as constructed sheets. Without the tag it writes a `<style>` the policy refuses, and the page can look right until a popup opens, so a browser test opens one under the real policy.
- **No class works that gives a value the design doesn't have.** `rounded-lg` or `shadow-md` otherwise works, and nobody sees that the value isn't the design's. Clearing Tailwind's own scales in `@theme` holds it: `--color-*`, `--text-*`, `--radius-*` and every shadow scale to `initial`, with the project's own values after. Whether `dark:` and bracketed values are allowed is each project's call.
- **Tailwind scans the app's folder and nothing else,** with `@import 'tailwindcss' source('.')`, and `@source not './**/*.test.*'` for the tests in it. Left alone it scans the whole repository, so a class named in a doc, a skill or a test ends up in the shipped CSS.
- **A test finds every class that makes no CSS.** Tailwind says nothing of one, and shadcn's components arrive with classes for tokens an app may not have.
- **`cn` is told the app's token names, in one file, and the lint refuses the plain `cn`.** It takes a text size it doesn't know for a colour, so `cn('text-body', 'text-primary')` drops the size. A test reads the tokens out of the stylesheet, so a new one can't be forgotten.

Read [references/tailwind-classes.md](references/tailwind-classes.md) when setting up the stylesheet, adding a token or a utility of the app's own, or when `cn` drops a class or keeps two that clash. It has the stylesheet, `cn`'s setup and both tests.

### Forms

- **Every form control sits in a `FormField`.** It takes the field's `name`, `label`, `error`, an optional `description` and an optional `aside` beside the label, and hands its child the control's `id`, `name`, `aria-invalid` and `aria-describedby`. The label, the error and the description are wired once, so every control is labelled and announces its error, and no form repeats the wiring. Copy [references/form-field.md](references/form-field.md) when the project has none; it builds on shadcn's `field` component.

## Example

The theme's tokens, in the app's stylesheet, after its opening lines. The first block is what a project sets, the second makes each one a utility:

```css
:root {
    --primary: oklch(0.21 0 0);
    --control-height-sm: 1.75rem;
    --control-height-md: 2rem;
    --control-radius: 0.5rem;
}

@theme inline {
    --color-primary: var(--primary);
    --spacing-control-sm: var(--control-height-sm);
    --spacing-control-md: var(--control-height-md);
    --radius-control: var(--control-radius);
}
```

A component in `components/ui/` then says `h-control-md rounded-control bg-primary`, where shadcn wrote `h-8 rounded-lg bg-primary`.

`vite.config.ts`, merged into the lint config:

```ts
lint: {
    overrides: [
        {
            // The rules shadcn's idiom trips as it arrives. Turn one back on once nothing here trips it.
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

**A component arrives and trips a rule in `components/ui/`.** Fix it if restyling will reach it anyway. Otherwise turn the rule off in the folder's override, not with a comment in the file.

## Anti-patterns

- ❌ A screen component holding every part's state, handlers and markup → parts, hooks and plain functions, each in its file.
- ❌ `useState` for each of `isOpen`, `isSaving`, `hasFailed` and `error` of one dialog → one state with named cases.
- ❌ A test file with every behaviour of a screen in it → a file for each part.
- ❌ `h-8`, `rounded-lg` or a colour's value in `components/ui/button.tsx`, where a token holds it.
- ❌ A component in `components/ui/` that imports a route or the app's data.
- ❌ A wrapper that overrides a component's classes to restyle it, in place of restyling it in `components/ui/`.
- ❌ `import { cn } from 'cn'` in a component.
- ❌ `shadcn add --overwrite` committed without its diff read.
- ❌ `src/components/ui/**` in the lint's or the formatter's `ignorePatterns`.
- ❌ A `<label htmlFor>`, `aria-describedby` or error `<p>` written by hand beside a control.

## Related

- [react-tooling](../react-tooling/SKILL.md): the lint, format and type check the override sits in
