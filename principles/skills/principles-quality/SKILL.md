---
name: principles-quality
description: Gates and how a change lands, in any language; done means every gate passes clean, a rule that must always hold is a gate where a tool can check it, no gate is loosened, a reason for each dependency, structural changes in commits of their own, the newest idioms in new code, and an environment rebuilt from what's committed. Use when configuring a linter, type checker or CI, silencing a finding, adding or upgrading a dependency, renaming or moving code, setting up a project's environment, and before calling work done.
---

# Quality Principles

Work is done when every gate passes clean, and a rule that must always hold is a gate, never a sentence. A change lands in a shape that reviews at a glance, and a clean checkout rebuilds everything it needs from what's committed.

## Rules

- **Call work done only when every gate passes clean,** and write code that already satisfies them, so running them changes nothing. A failure that was there before the task, in code it doesn't touch, is reported, not fixed.
- **Where a rule must always hold and a tool can check it, hold it with a gate,** a lint rule or a test, never only a sentence in a README, because a sentence is read once and a gate fails the day the rule breaks.
- **Never loosen a gate to get green:** fix the code, not the limit or the ignore list. A suppression names its rule and its reason, and a baseline only shrinks, because a loosened gate stops guarding everything after it.
- **Give every new dependency its reason in the change that adds it,** because each is code nobody here reviewed and one more thing to upgrade.
- **Keep a structural change, such as a rename, a move, a modernisation or an upgrade, in a commit of its own,** never mixed with a behaviour change, so it reviews at a glance.
- **Rename with a type-aware rename where the language has one, then search for the references it can't see,** such as strings, templates and config, never a blind find-and-replace, so each reference changes by what it is, not how it's spelled.
- **Write new code in the newest idioms the language version allows, even beside older code,** because matching the older style spreads it. Modernise old code only where the task touches it, and report the rest rather than change it. Layout, helpers, framework APIs and the libraries a project chose still follow the project, because an idiom stays in its line while a second layout or helper splits the codebase.
- **Keep the working environment rebuildable from what's committed at any time:** data the project relies on made by committed set-up scripts, settings in committed templates, installs from the lockfile, never a step done by hand, so a clean checkout gives anyone the same environment.

## Anti-patterns

- ❌ Raising a complexity limit, or adding a file to the ignore list, to clear a finding → change the code until it passes.
- ❌ A suppression with no rule named, or no reason → name both, or fix the finding.
- ❌ Something the project relies on, made by hand → a committed set-up script that makes it.
- ❌ A rename by blind search-and-replace → the type-aware rename, then a search for the references it can't see.

## Related

- [principles](../principles/SKILL.md) — the house way, and how a framework or language plugin's skill ranks against these.
- [principles-code](../principles-code/SKILL.md) — the code the gates hold.
- [principles-testing](../principles-testing/SKILL.md) — the suite that runs as a gate.
