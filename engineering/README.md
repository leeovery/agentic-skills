<div align="center">

# 🧭 Engineering Skills

**The engineering principles above every framework and language**

How code reads, where it lives, how types, errors and tests are handled,
<br>and the gates work passes before it is done.

[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](../LICENSE)

[Installation](#installation) · [Skills](#skills) · [All plugins](../README.md)

</div>

---

**These are opinionated.** Every file is written as if it were to be printed and hung in the Louvre: small parts, well named and well organised, tests included. They favour declarative code with a pure core and pipelines over loops, one job and one owner for every unit and rule, data parsed once at the edge into typed values checked where they're built, errors that fail loudly and are handled once, tests and their support code given the product's care, and gates over sentences. They hold only the choices, never how to write code a capable agent already writes well, and every rule holds alike in a Go CLI, a Rust library, TypeScript, React, Vue and Laravel. They won't be for everyone, and that's okay.

**This is a work in progress.** I refine them as I use them in real projects.

**Renamed from `principles`.** Until 2026-12-19 this plugin was called `principles`, with the principles split across four skills. If you installed `principles`, remove it and add `engineering`:

```bash
npx agntc@latest remove leeovery/agentic-skills/principles
npx agntc@latest add leeovery/agentic-skills/engineering
```

## Installation

It comes with each of the plugins for code when agntc adds them. Add it yourself to a project that has none of them, or that had one before it brought this.

Install it per project, beside the project's framework or language plugin, never globally: an install in the project is also how a shared repository carries the principles to whoever else works there. Where they disagree, the project's settled way wins, then a framework or language plugin's skill, then a principle, each the narrower decision than the next; where one says nothing, the next holds. Where two plugins' skills overlap, the narrower one wins: a skill for one framework's use of a library over the library's own skill.

### agntc (recommended)

```bash
npx agntc@latest add leeovery/agentic-skills/engineering
```

Remove it with `npx agntc@latest remove leeovery/agentic-skills/engineering`.

### Vercel Skills CLI

```bash
npx skills add leeovery/agentic-skills/engineering
```

## Skills

| Skill | Description |
|-------|-------------|
| [**engineering-principles**](skills/engineering-principles/) | The principles, which apply together whenever code is written: beautiful, well-organised code in small parts as the bar; which way wins between the project, a plugin's skill and a principle; blocks named for what they do, a pure core and pipelines over loops, one job and one owner per unit, seams around vendors, data parsed at the edge, values checked where they're built, matches that cover every case and errors handled once; tests given the product's care, a failing test for every rule and one behaviour per test; gates over sentences, no loosened gate, structural changes apart and a rebuildable environment |
| [**chestertons-fence**](skills/chestertons-fence/) | Understand why something exists before changing or removing it: existing code, config and infrastructure are presumed to encode a reason, unless the task or a compiler or linter calls for the removal |
