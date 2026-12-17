---
name: principles-quality
description: Gates and how a change lands, in any language; done means every gate passes clean, a rule that must always hold is a gate, no gate is loosened, strict types at the level that finds bugs, a reason for each dependency, structural changes in commits of their own, the newest idioms, and an environment rebuilt from what's committed. Use when configuring a linter, type checker or CI, silencing a finding, adding or upgrading a dependency, renaming or moving code, setting up a project's environment, and before calling work done.
---

# Quality Principles

Work is done when every gate passes clean, and a rule that must always hold is a gate, never a sentence. A change lands in a shape that reviews at a glance, and a clean checkout rebuilds everything it needs from what's committed.

## Rules

- **Call work done only when every gate passes clean,** and write code that already satisfies them, so running them changes nothing.
- **Hold a rule that must always hold with a gate,** a lint rule, an architecture test or a source guard, never a sentence in a README, because a sentence is read once and a gate fails the day the rule breaks.
- **Never loosen a gate to get green:** fix the code, not the limit or the ignore list. A suppression names its rule and its reason, and a baseline only shrinks, because a loosened gate stops guarding everything after it.
- **Make strict types a gate, in each language at the level that finds bugs and no further,** because past that level the checker forces verbose, messy code.
- **Give every new dependency its reason in the change that adds it,** because each is code nobody here reviewed and one more thing to upgrade.
- **Keep a structural change, such as a rename, a move, a modernisation or an upgrade, in a commit of its own,** never mixed with a behaviour change, and rename with a type-aware tool, never find-and-replace, so the structural commit reviews at a glance.
- **Write new code in the newest idioms the language version allows, even beside older code,** and modernise old code in a commit of its own, because matching the older style spreads it. Layout, helpers and the libraries a project chose still follow the project, because an idiom stays in its line while a second layout or helper splits the codebase.
- **Keep the working environment rebuildable from what's committed at any time:** data that must persist in a seeder, settings in committed templates, installs from the lockfile, never a row or a step done by hand, so a clean checkout gives anyone the same environment.

## Anti-patterns

- ❌ Raising a complexity limit, or adding a file to the ignore list, to clear a finding → change the code until it passes.
- ❌ A suppression with no rule named, or no reason → name both, or fix the finding.
- ❌ A record added by hand in a database console or an admin screen that the project relies on → a seeder that makes it.
- ❌ A rename by search-and-replace across the codebase → the type-aware rename, which changes each reference by what it is, not how it's spelled.

## Related

- [principles](../principles/SKILL.md) — the house way, and how a framework skill's rule ranks against these.
- [principles-code](../principles-code/SKILL.md) — the code the gates hold.
- [principles-testing](../principles-testing/SKILL.md) — the suite that runs as a gate.
