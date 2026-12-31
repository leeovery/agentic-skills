<div align="center">

# 🔷 TypeScript Skills

**Opinionated TypeScript structure for AI coding agents**

Where the code outside your components lives, how it's shaped,
<br>and how its scripts and tests are held to the same bar.

[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](../LICENSE)
[![TypeScript](https://img.shields.io/badge/TypeScript-3178C6.svg)](https://www.typescriptlang.org)

[Installation](#installation) · [Skills](#skills) · [All plugins](../README.md)

</div>

---

**These are opinionated.** They hold the choices made for TypeScript outside its components, in an app or a script Node runs, not how to write TypeScript: a folder for each subject with imports going one way, functions unless something holds state, the part everything goes through kept to wiring, named states in place of flags, one small store type and no library for it, `type` and never `interface`, fixed values in capitals, and scripts written and checked like the rest of the code. They won't be for everyone, and that's okay.

**This is a work in progress.** The plugin holds only what's been decided, and it grows as real projects make more choices.

## Installation

### agntc (recommended)

```bash
npx agntc@latest add leeovery/agentic-skills/typescript
```

This adds the [engineering](../engineering/) plugin too: the principles that apply whatever the code is written in. `--alone` leaves it out. The [react](../react/) and [nuxt](../nuxt/) plugins bring this one with them. Where a framework's own skill differs, it wins: Nuxt groups its files by kind, for one.

Remove this plugin with `npx agntc@latest remove leeovery/agentic-skills/typescript`. The engineering plugin stays until you remove it.

### Vercel Skills CLI

This CLI doesn't bring the engineering plugin, so add both:

```bash
npx skills add leeovery/agentic-skills/typescript
npx skills add leeovery/agentic-skills/engineering
```

## Skills

| Skill | Description |
|-------|-------------|
| [**typescript-architecture**](skills/typescript-architecture/) | A folder for each subject, walls and no cycles, the middle kept to wiring, state held in one small store type, late answers dropped, one way to write types, constants and functions, and scripts and tests held to the same bar |
