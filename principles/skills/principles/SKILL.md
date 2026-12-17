---
name: principles
description: The house way of writing code in any language or framework; one way picked and kept, and the order that ranks the project's settled way, a framework or language plugin's skill and a principle where they disagree. Use before writing, changing or reviewing code, in any language.
---

# Principles

Of the several ways a language allows, the house picks one and keeps to it, so choices go faster and its projects read alike. These skills hold the preferences that sit above every framework and language: how code reads, where it lives, how types, errors and tests are handled, and the gates work passes before it is done. Together they are what clean code means here. They hold only what is decided; where they say nothing, the project decides.

## Rules

- **The project's settled way wins, then a framework or language plugin's skill, then a principle; where one says nothing, the next holds.** Each is a narrower decision than the one after it: the project's way is made for this codebase, a plugin's skill for one framework or language. Where two plugins' skills overlap, the narrower one wins for the same reason: a skill for one framework's use of a library over the library's own skill.
- **In an existing codebase, add no second way beside the settled one, even where the house decides otherwise,** such as a second helper or a second validation API, because two ways give every change two possible shapes. A gate the project already runs, such as a coverage threshold, is part of its way. The house's way holds in a new project and in whatever a project hasn't settled, and there, too, never add a second.
- **Change a project's settled way only as a change of its own, proposed to the user, never in passing,** because a way shifted inside another task is a decision nobody made.
- **Where none of the three settles it, follow the code around it or ask.** Never invent a convention, because one made up in passing becomes a way nobody chose.

## Related

- [principles-code](../principles-code/SKILL.md) — how code reads, where it lives, its types and its errors. Use when writing or changing code, deciding where it lives, taking in data from outside, or creating, handling or translating an error.
- [principles-testing](../principles-testing/SKILL.md) — tests and the code that supports them. Use when writing or changing tests or their fakes, builders and set-up, or judging whether tests are strong enough.
- [principles-quality](../principles-quality/SKILL.md) — gates and how a change lands. Use when configuring a linter, type checker or CI, silencing a finding, adding or upgrading a dependency, renaming or moving code, setting up a project's environment, and before calling work done.
- [chestertons-fence](../chestertons-fence/SKILL.md) — understand why something exists before changing or removing it. Use when modifying, deleting or cleaning up existing code, config, branches, files, dependencies or infrastructure, or when something looks unused, dead or wrong.
