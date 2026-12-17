# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## The React Compiler's Oxc port is experimental

- **Seen:** @vitejs/plugin-react 6.3.1, babel-plugin-react-compiler 1.0.0, 2026-12-16
- **What happens:** plugin-react's own `compiler` option runs the Oxc port of the React Compiler, which is still marked experimental. The stable compiler is the Babel plugin, run through `@rolldown/plugin-babel` with `reactCompilerPreset()`.
- **Affects:** the React Compiler runs as its stable Babel plugin, in place of `react({ compiler: true })`.
- **Fixed when:** plugin-react's docs drop the experimental label from `compiler`. Then use `react({ compiler: true })` and remove `@rolldown/plugin-babel`, `babel-plugin-react-compiler` and the `babel()` plugin.

## tsrs rejects `baseUrl`

- **Seen:** vite-plus 1.11.0 (tsrs, its port of TypeScript 7), typescript 7.0.2, 2026-12-16
- **What happens:** the type check `vp check` runs is tsrs, which doesn't support `baseUrl` in `tsconfig.json`. `paths` alone maps `@/*` to `src/*`.
- **Affects:** the stricter tsconfig: it has no `"baseUrl": "."`.
- **Fixed when:** `vp check` passes with `"baseUrl": "."` set.

## Oxlint has no testing-library rules of its own

- **Seen:** oxlint 1.98.0, eslint-plugin-testing-library 7.16.3, 2026-12-16
- **What happens:** Oxlint has no native testing-library plugin, so the rules load from the ESLint plugin through `jsPlugins`.
- **Affects:** testing-library's rules on test files.
- **Fixed when:** Oxlint's plugin list includes testing-library. Then move the rules to it and drop the `jsPlugins` entry.

## agntc installs the skills inside the project

- **Seen:** agntc, version not recorded, installing laravel/v0.2.10, 2026-12-16
- **What happens:** agntc writes the installed skills, their references included, to `.claude/skills/`, and its manifest to `.agntc/`, inside the project. A linted reference's imports and idioms fail `vp check`. The skills' TypeScript and JSON references ship as code blocks in `.md` files for the same reason.
- **Affects:** lint and format leave out `.agntc/**` and `.claude/**`.
- **Fixed when:** agntc installs outside the project tree, or `vp check` passes on a project with the skills installed and those patterns removed.
