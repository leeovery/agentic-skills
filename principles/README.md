<div align="center">

# 🧭 Principles Skills

**The engineering principles above every framework and language**

How code reads, where it lives, how types, errors and tests are handled,
<br>and the gates work passes before it is done.

[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](../LICENSE)

[Installation](#installation) · [Skills](#skills) · [All plugins](../README.md)

</div>

---

**These are opinionated.** They favour declarative code with a pure core and pipelines over loops, one job and one owner for every unit and rule, data parsed once at the edge into typed values checked where they're built, errors that fail loudly and are handled once, tests and their support code given the product's care, and gates over sentences. They hold only the choices, never how to write code a capable agent already writes well, and every rule holds alike in a Go CLI, a Rust library, TypeScript, React, Vue and Laravel. They won't be for everyone, and that's okay.

**This is a work in progress.** I refine them as I use them in real projects.

## Installation

Install it per project, beside the project's framework or language plugin, never globally: an install in the project is also how a shared repository carries the principles to whoever else works there. Where they disagree, the project's settled way wins, then a framework or language plugin's skill, then a principle, each the narrower decision than the next; where one says nothing, the next holds. Where two plugins' skills overlap, the narrower one wins: a skill for one framework's use of a library over the library's own skill.

### agntc (recommended)

```bash
npx agntc@latest add leeovery/agentic-skills/principles
```

Remove it with `npx agntc@latest remove leeovery/agentic-skills/principles`.

### Vercel Skills CLI

```bash
npx skills add leeovery/agentic-skills/principles
```

## Skills

| Skill | Description |
|-------|-------------|
| [**principles**](skills/principles/) | The house way: one way picked and kept, and the order that ranks the project's settled way, a framework or language plugin's skill and a principle |
| [**principles-code**](skills/principles-code/) | Blocks named for what they do, a pure core and pipelines over loops, one job and one owner per unit, seams around vendors, data parsed at the edge, values checked where they're built, matches that cover every case, and errors handled once |
| [**principles-testing**](skills/principles-testing/) | Test code given the product's care, a failing test for every rule, one behaviour per test, input built from defaults and never shared, and coverage as a map |
| [**principles-quality**](skills/principles-quality/) | Gates over sentences, no loosened gate, a reason for each dependency, structural changes apart, the newest idioms, and a rebuildable environment |
| [**chestertons-fence**](skills/chestertons-fence/) | Understand why something exists before changing or removing it: existing code, config and infrastructure are presumed to encode a reason, unless the task or a compiler or linter calls for the removal |
