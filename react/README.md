<div align="center">

# ⚛️ React Skills

**Opinionated React choices for AI coding agents**

The toolchain, shadcn's components and form fields,
<br>as the house sets them up on Vite+.

[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](../LICENSE)
[![React 19](https://img.shields.io/badge/React-19-61DAFB.svg)](https://react.dev)
[![Vite+](https://img.shields.io/badge/Vite%2B-1-646CFF.svg)](https://viteplus.dev)
[![shadcn/ui](https://img.shields.io/badge/shadcn%2Fui-4-000000.svg)](https://ui.shadcn.com)

[Installation](#installation) · [Skills](#skills) · [All plugins](../README.md)

</div>

---

**These are opinionated.** They hold the choices made for a React app, not how to write React: small components that each do one job, one static check, a strict lint and tsconfig, the React Compiler in place of hand-written memoisation, shadcn's components owned by the app and restyled in place, and every form control in one `FormField`. They won't be for everyone, and that's okay.

**This is a work in progress.** The plugin holds only what's been decided, and it grows as real projects make more choices.

## Installation

### agntc (recommended)

```bash
npx agntc@latest add leeovery/agentic-skills/react
```

This adds two more plugins: [engineering](../engineering/), the principles that apply whatever the code is written in, and [typescript](../typescript/), for the code outside your components. `--alone` leaves them out. An update never adds them, so a project that already has this plugin adds those itself.

Remove this plugin with `npx agntc@latest remove leeovery/agentic-skills/react`. The other two stay until you remove them.

### Vercel Skills CLI

This CLI doesn't bring the other two, so add all three:

```bash
npx skills add leeovery/agentic-skills/react
npx skills add leeovery/agentic-skills/typescript
npx skills add leeovery/agentic-skills/engineering
```

## Skills

| Skill | Description |
|-------|-------------|
| [**react-tooling**](skills/react-tooling/) | Vite+ with `vp check` as the one static check, a strict lint and tsconfig, oxfmt, formatting on commit, the React Compiler, tests in real browsers, and walled folders |
| [**react-components**](skills/react-components/) | Components kept small and split by job, with their state in hooks and their working out in plain functions; shadcn's components owned and restyled in place, driven by tokens, Tailwind classes held to them, and every form control in a `FormField` |
