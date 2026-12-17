---
name: principles
description: The house way of writing code in any language or framework; one way picked and kept in every project, the project's way where the house has none, and how a framework skill's rule ranks against a principle. Use before writing, changing or reviewing code, in any language.
---

# Principles

Of the several ways a language allows, the house picks one and keeps it in every project, so choices go faster and every project reads like the others. These skills hold the preferences that sit above every framework and language: how code reads, where it lives, how types, errors and tests are handled, and the gates work passes before it is done. Together they are what clean code means here. They hold only what is decided; where they say nothing, the project decides.

## Rules

- **Pick one way and keep it in every project.** Where the house has a way, use it and never add a second, because one way narrows every choice and makes projects match.
- **Where a project has settled something the house hasn't, follow the project.** Add no second way beside it, such as a second helper or a second validation API, because two ways give every change two possible shapes.
- **Where nothing is settled, follow the code around it or ask.** Never invent a convention, because one made up in passing becomes a way nobody chose.
- **A framework skill's rule wins over a principle inside its framework.** It is the narrower decision; where the framework skill says nothing, the principle holds.

## Related

- [principles-code](../principles-code/SKILL.md) — how code reads, where it lives, its types and its errors. Use when writing or changing code, deciding where it lives, taking in data from outside, or raising, catching or translating an error.
- [principles-testing](../principles-testing/SKILL.md) — tests and the code that supports them. Use when writing or changing tests, fakes, builders, factories or seeders, or judging whether tests are strong enough.
- [principles-quality](../principles-quality/SKILL.md) — gates and how a change lands. Use when configuring a linter, type checker or CI, silencing a finding, adding or upgrading a dependency, renaming or moving code, setting up a project's environment, and before calling work done.
- [chestertons-fence](../chestertons-fence/SKILL.md) — understand why something exists before changing or removing it. Use when modifying, deleting or cleaning up existing code, config, branches, files, dependencies or infrastructure, or when something looks unused, dead or wrong.
