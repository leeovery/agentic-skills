# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## The React Compiler's Oxc port is experimental

- **Seen:** @vitejs/plugin-react 6.4.0, babel-plugin-react-compiler 1.0.0, 2026-12-29
- **What happens:** plugin-react's own `compiler` option runs the Oxc port of the React Compiler, which is still marked experimental. The stable compiler is the Babel plugin, run through `@rolldown/plugin-babel` with `reactCompilerPreset()`.
- **Affects:** the React Compiler runs as its stable Babel plugin, in place of `react({ compiler: true })`.
- **Fixed when:** plugin-react's docs drop the experimental label from `compiler`. Then use `react({ compiler: true })`, install `oxc-transform-react`, which it needs, and remove `@rolldown/plugin-babel`, `babel-plugin-react-compiler` and the `babel()` plugin.

## shadcn's guide adds a `baseUrl` the type check refuses

- **Seen:** vite-plus 1.12.0 (tsrs 7.1.0, its port of TypeScript 7), shadcn 4.24.1, 2026-12-29
- **What happens:** TypeScript 7 removed `baseUrl`, so `vp check` fails on a `tsconfig.json` that has it, and shadcn's guide for Vite still says to add it. `paths` alone maps `@/*` to `./src/*`, and needs the `./`.
- **Affects:** the stricter tsconfig: it has no `"baseUrl": "."`.
- **Fixed when:** shadcn's guide for Vite no longer adds `baseUrl`.

## Oxlint has no testing-library rules of its own

- **Seen:** vite-plus 1.12.0, oxlint 1.99.0, eslint-plugin-testing-library 7.16.3, 2026-12-29
- **What happens:** Oxlint has no native testing-library plugin, so the rules load from the ESLint plugin through `jsPlugins`.
- **Affects:** testing-library's rules on test files.
- **Fixed when:** Oxlint's plugin list includes testing-library. Then move the rules to it and drop the `jsPlugins` entry.

## A `!` in one pattern group lets an import past the others

- **Seen:** vite-plus 1.12.0, oxlint 1.99.0, 2026-12-26
- **What happens:** in `no-restricted-imports`, an import that one group lets in with `!` isn't checked against the other groups either, whatever order they're in. A `regex` entry placed before that group still holds; one placed after it doesn't.
- **Affects:** a walled folder with more than one message. Every refusal but the allowlist is a `regex`, and comes before it.
- **Fixed when:** `{ group: ['../**'] }` beside `{ group: ['*', '!../**'] }` refuses `../x`.

## A package a test newly imports gives the browser tests a second React

- **Seen:** vite-plus 1.12.0, vitest 5.1.2, @ui-sdk/react 0.1.0-beta.26, cn 0.5.2, lucide-react 1.96.0, 2026-12-29
- **What happens:** Vite bundles dependencies ahead, and again when a test first imports a new one, or another entry point of one, such as a second UI SDK component. The page then holds two Reacts, and tests fail with "Invalid hook call" or an undefined store. The next run passes, so it looks like a flaky test.
- **Affects:** `optimizeDeps.exclude` in `vite.config.ts` names `@ui-sdk/react`, `@ui-sdk/core`, `cn` and `lucide-react`. They're ES modules already, so they need no bundling ahead.
- **Fixed when:** with the exclusion gone, the first run after a test imports a new package or entry point passes.

## agntc installs the skills inside the project

- **Seen:** agntc 0.8.0, vite-plus 1.12.0, 2026-12-29
- **What happens:** agntc writes the installed skills, their references included, to `.claude/skills/`, and its manifest to `.agntc/`, inside the project. The manifest isn't in the house format, so it fails `vp check`, and so would a reference linted as source. The skills' TypeScript and JSON references ship as code blocks in `.md` files for that reason.
- **Affects:** lint and format leave out `.agntc/**` and `.claude/**`.
- **Fixed when:** agntc installs outside the project tree, or `vp check` passes on a project with the skills installed and those patterns removed.
