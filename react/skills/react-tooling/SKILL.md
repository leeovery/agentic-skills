---
name: react-tooling
description: The house's Vite+ toolchain for a React app - vp check as the one static check with the type check inside it, Oxlint's correctness and suspicious categories as errors, a tsconfig stricter than strict, oxfmt at 100 columns, formatting on commit with vp staged, the React Compiler in place of hand-written memoisation, tests in real browsers, and folders walled off from React or the app. Use when setting up or changing a React app's vite.config.ts, tsconfig.json or package.json scripts, its lint, format or commit hook, when a test depends on layout, focus or CSS, when a folder must stay free of React or the app, or when reaching for useMemo, useCallback or memo.
---

# React Tooling

A React app runs on Vite+, configured in one `vite.config.ts`, and the house runs it stricter than its defaults. One check formats, lints and type-checks, and fails on any of them. The lint errors on whole categories, not only on the rules someone thought to list, and the tsconfig closes what `strict` leaves open. The React Compiler memoises, so nobody does it by hand.

## Rules

- **`vp check` is the one static check.** `typeCheck: true` in the lint options runs the type check inside it, so there's no `tsc --noEmit` script: format, lint and types pass or fail together. `build` runs `vp check --no-fmt --no-lint` before it bundles, so nothing ships that doesn't type-check.
- **Oxlint's correctness and suspicious categories are errors, with the house's rules on top.** A lint built only from listed rules fails only on what someone thought to list; a category catches the rest. The house's rules add the import, React, type-safety and Vitest rules the categories leave out.
- **Testing-library's rules run on test files only.** `jsPlugins` loads `eslint-plugin-testing-library`, and an override on `src/**/*.test.{ts,tsx}` turns its rules on: they mean nothing outside a test.
- **The tsconfig is stricter than `strict`.** Its `compilerOptions` add `noUncheckedIndexedAccess`, `exactOptionalPropertyTypes`, `noImplicitOverride`, `noFallthroughCasesInSwitch`, `noImplicitReturns`, `verbatimModuleSyntax` and `erasableSyntaxOnly`, and its `include` holds `vite.config.ts`, so the config is type-checked too. A project's own options join them; none of them is dropped.
- **One house format: oxfmt at `printWidth` 100**, with `tabWidth` 4, single quotes, and Tailwind's classes sorted against the app's stylesheet. Every project formats the same way, so code moves between them without a style diff. 100 over the default 80 keeps a JSX element with a few props on one line.
- **Lint and format leave out `.agntc/**` and `.claude/**`.** The skills installed there aren't the project's source.
- **Format on commit, nothing else.** `vp staged` runs `vp fmt` on the staged files, so it formats exactly what's committed and no commit carries style noise. `vp check` and `vp test` run on demand, not as hooks.
- **The React Compiler runs as its stable Babel plugin, for now.** `babel({ presets: [reactCompilerPreset()] })`, from `@rolldown/plugin-babel`, beside a plain `react()`, in place of `react({ compiler: true })`.
- **No hand-written `useMemo`, `useCallback` or `memo`.** The compiler memoises every component and hook it compiles; one written by hand beside it is noise.
- **Tests that depend on layout, focus or CSS run in real browsers,** as a Vitest project of their own beside the Node one, in the browsers the project promises, Chromium at least. A simulated DOM has no layout and doesn't apply a stylesheet as a browser does. A test that mounts the app's components loads the app's plugins and its real stylesheet, or it proves an unstyled component.
- **The browser project has a `testTimeout` of its own, about 10 seconds.** A locator that never matches waits out the whole timeout, in each browser: at 30 seconds, one broken line takes over half a minute to go red.
- **A folder kept free of React, or of the app, is walled by an allowlist:** `*`, then `!` for what it may import. A list of what's banned lets in every package nobody thought to name.
- **A walled folder is also type-checked by itself,** by a `tsconfig.json` of its own with `types: []`. The lint says what's wrong at the line; this catches what it can't see, such as `React.ReactNode` with no import.
- **The walls are tested.** One test lints sample files, each trying one way round, in a temporary project with the real config, because a lint rule that matches nothing looks the same as one that holds.

Read [references/vite-config.md](references/vite-config.md) when creating or changing `vite.config.ts`: a lint rule, a plugin, the format, the commit hook or the test projects.

Read [references/walled-folder.md](references/walled-folder.md) before walling off a folder, or changing what one may import. It has the lint for a project that imports by alias and for one that uses relative paths, what gets round each rule, the `tsconfig.json` and the test.

Read [references/known-issues.md](references/known-issues.md) when the check, the lint, the type check or the React Compiler misbehaves, when a refused import gets past the lint, or when a browser test fails once and then passes.

## Example

`package.json`:

```json
"scripts": {
    "dev": "vp dev",
    "build": "vp check --no-fmt --no-lint && vp build",
    "check": "vp check",
    "test": "vp test"
}
```

`tsconfig.json`:

```jsonc
{
    "compilerOptions": {
        // ...the project's own options
        "strict": true,
        "noUncheckedIndexedAccess": true,
        "exactOptionalPropertyTypes": true,
        "noImplicitOverride": true,
        "noFallthroughCasesInSwitch": true,
        "noImplicitReturns": true,
        "verbatimModuleSyntax": true,
        "erasableSyntaxOnly": true
    },
    "include": ["src/**/*.ts", "src/**/*.tsx", "vite.config.ts"]
}
```

A derived value is a plain `const`; the compiler decides what to keep between renders:

```tsx
export function OrderSummary({ lines }: { lines: OrderLine[] }) {
    const total = lines.reduce((sum, line) => sum + line.price * line.quantity, 0);

    return <p>{formatMoney(total)}</p>;
}
```

## Reach for these when the situation calls for it

**A folder beside the source isn't the project's code**, such as another tool's files or generated output. Add it to both `lint.ignorePatterns` and `fmt.ignorePatterns`, as `.agntc/**` and `.claude/**` are.

## Anti-patterns

- ❌ An `eslint.config.js`, a `.prettierrc`, or a `tsc --noEmit` script.
- ❌ lint-staged or Husky beside `vp staged`, or `vp check` or `vp test` as a commit hook.
- ❌ `const total = useMemo(() => sum(lines), [lines])`, `const onSave = useCallback(...)`, or `export default memo(OrderRow)`.
- ❌ A walled folder's lint that lists the packages it bans.
- ❌ A strict flag turned off because a type won't fit.

## Related

- [react-components](../react-components/SKILL.md): shadcn's components, their scoped lint override, and `FormField`
