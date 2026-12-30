---
name: engineering-principles
description: The house's engineering principles for any language or framework; beautiful, well-organised code in small parts as the bar for all of it, tests included, then which way wins, a pure core and pipelines, one job and one owner per unit, data typed at the edge, errors handled once, tests given the product's care, and gates over sentences. Use before writing, changing or reviewing code, or tests, in any language, and when configuring a linter, type checker or CI, silencing a finding, adding a dependency, renaming or moving code, setting up a project's environment, and before calling work done.
---

# Engineering Principles

Of the several ways a language allows, the house picks one and keeps to it, so choices go faster and its projects read alike. These principles sit above every framework and language, and they apply together whenever code is written: how code reads, where it lives, how types, errors and tests are handled, and the gates work passes before it is done. Together they are what clean code means here. They hold only what is decided; where they say nothing, the project decides.

## The bar

**Write every file as if it were to be printed and hung in the Louvre.** This is the bar for what you write, and every rule below serves it.

Beautiful code is well modelled, composed of small parts, each named for what it is, and easy to test. Everything has its one place. Nothing is clever where something plain would do, and nothing is there that a reader would take out. Tests, helpers and scripts are held to it equally.

- **Keep every file, unit and function as small as its one job allows.** A small part can be named, tested and read whole, by a person or an agent. A file of 2,000 lines can't, and that's where mistakes hide. Length is the sign, never the place to cut: a long file is almost always doing several jobs, so find them and split there.
- **Hold to it whether or not a person will read the code,** because it still has to last, be reviewed and be changed, and tidy code is easier for an agent too.
- **Go slow to go fast.** Where good design and an earlier date pull apart, the design wins, because the time comes back with every later change: say what it costs, and build it properly. Code that works but doesn't read this way isn't done.
- **Use judgement, not dogma.** Rules of thumb such as DRY and SOLID are followed where they make the code clearer, and broken where they don't.

## Rules

### Which way wins

- **The project's settled way wins, then a framework or language plugin's skill, then a principle; where one says nothing, the next holds.** Each is a narrower decision than the one after it: the project's way is made for this codebase, a plugin's skill for one framework or language. Where two plugins' skills overlap, the narrower one wins for the same reason: a skill for one framework's use of a library over the library's own skill.
- **In an existing codebase, add no second way beside the settled one, even where the house decides otherwise,** such as a second helper or a second validation API, because two ways give every change two possible shapes. A gate the project already runs, such as a coverage threshold, is part of its way. The house's way holds in a new project and in whatever a project hasn't settled, and there, too, never add a second.
- **Change a project's settled way only as a change of its own, proposed to the user, never in passing,** because a way shifted inside another task is a decision nobody made.
- **Where none of the three settles it, follow the code around it or ask.** Never invent a convention, because one made up in passing becomes a way nobody chose.
- **A plugin's skill is written for the latest versions.** In a project on older ones, propose the upgrade if nothing holds it back. Until it's made, keep to the skill's approach, and look up how the project's own versions do it in their documentation, never from memory, because the approach still holds where the API doesn't.

### Code

#### Shape

- **Name a block by what it does.** A block that needs a comment to say what it does becomes a function named in the domain's words, so a caller reads as a statement of what happens.
- **Write a pipeline or a fluent chain over a loop where the language has them and the chain reads as a statement of what happens.** The code then says what it produces rather than how it steps; a loop stays where it reads better, such as one that exits early or awaits each step in turn, and in a language whose idiom is the loop.
- **Keep calculations pure and push the reads and writes to the edges of an operation.** A calculation takes loaded values and returns a result with no side effects, and the operation loads, decides through those calculations, then writes, so the decision is tested without the reads and writes around it.
- **A doc comment on a public API says what it does for its callers; every other comment says why:** a constraint, or something that looks wrong and was proven right. Never the agent's context ("as requested") or the change, because the commit holds that and a comment about it is wrong by the next one.

#### Structure

- **Give each unit one job, and split by job, never by length.** Split a unit before giving it a second job, never after, because by then more is built on it. Never invent a grab-bag module, such as `utils`, `helpers` or `common`, for your own code, because a grab bag gives code no reason to live anywhere else. A folder a framework or tool owns stays where it is.
- **Give every rule one owner.** A second caller calls the owner, and a copy in code the task touches is lifted into it, never patched where it sits, because two copies drift. A copy outside the task is reported, not changed. Code that only looks alike, and would change for different reasons, isn't a copy: leave it apart, because sharing it ties the two together.
- **Put each vendor's API or SDK behind a seam you own,** shaped by what your code calls, and never fake the vendor's own types, so the vendor's next release changes one adapter.
- **Add no abstraction until something uses it:** no abstract type over a single implementation until a second implementation or a test's fake needs one, and no empty unit or folder for later, because unused indirection costs every reader and saves none.

#### Types

- **Parse outside data once, at the edge, into typed values,** through one parser per source, so untyped data never reaches the domain. A schema or a deserialiser counts as that parser. Send data out through a shape of its own that names each field, never a domain value as it is, so a new field never ships unseen.
- **Whatever builds a value checks its rules,** so there is no separate validate call for a caller to forget.
- **Let the compiler or checker prove a match covers every case,** so a new case fails loudly at every match. Where it can't, the only default arm fails, with an assert-never, an error or a panic; never a default that handles a case quietly. A set an outside system owns is the exception, since it may grow without us.

#### Errors

- **Fail loudly.** A required value that's missing or bad fails at the earliest point, never covered by a quiet default, an empty fallback or a swallowed error that lets the code carry on wrong. A default that is the real, chosen value is fine.
- **Handle each error once:** handle it or pass it on, never log it and pass it on, so one failure makes one report.
- **Translate a vendor's error into your own in the adapter that calls the vendor,** keeping the original as its cause, so callers depend on your errors and not a vendor's.

### Testing

- **Give tests and their support code the product's care.** Helpers, fakes, builders and set-up scripts are reviewed and refactored, and something new goes where it belongs, never appended to the nearest file, because it is all code the next change has to read and trust.
- **Give every rule a test that fails when the rule goes, and see each new test fail before it passes,** so no rule goes untested and no test is one that can't fail.
- **Test one behaviour per test, named as that behaviour in a sentence,** so the failing test's name is the first line of the bug report. Use a table of cases only when the cases differ by data alone.
- **Build each test's input from defaults that show only what the test is about,** with a test data builder or a helper, never input shared across tests or every field spelled out, so a reader sees what matters and a shared change breaks nothing unrelated.
- **Read coverage to find what nothing runs, and never set it as a target or a gate,** because a target gets met by tests that check nothing.

### Quality

- **Call work done only when every gate passes clean,** and write code that already satisfies them, so running them changes nothing. A failure that was there before the task, in code it doesn't touch, is reported, not fixed.
- **Where a rule must always hold and a tool can check it, hold it with a gate,** a lint rule or a test, never only a sentence in a README, because a sentence is read once and a gate fails the day the rule breaks.
- **Never loosen a gate to get green:** fix the code, not the limit or the ignore list. A suppression names its rule and its reason, and a baseline only shrinks, because a loosened gate stops guarding everything after it.
- **Give every new dependency its reason in the change that adds it,** because each is code nobody here reviewed and one more thing to upgrade.
- **Keep a structural change, such as a rename, a move, a modernisation or an upgrade, in a commit of its own,** never mixed with a behaviour change, so it reviews at a glance.
- **Rename with a type-aware rename where the language has one, then search for the references it can't see,** such as strings, templates and config, never a blind find-and-replace, so each reference changes by what it is, not how it's spelled.
- **Write new code in the newest idioms the language version allows, even beside older code,** because matching the older style spreads it. Modernise old code only where the task touches it, and report the rest rather than change it. Layout, helpers, framework APIs and the libraries a project chose still follow the project, because an idiom stays in its line while a second layout or helper splits the codebase.
- **Keep the working environment rebuildable from what's committed at any time:** data the project relies on made by committed set-up scripts, settings in committed templates, installs from the lockfile, never a step done by hand, so a clean checkout gives anyone the same environment.

## Anti-patterns

### Code

- ❌ A new feature added to a file that's already hard to read, to be tidied later → a unit of its own, named for its job.
- ❌ A flag or a status field recording whether a value has been validated → the check made where the value is built.
- ❌ A domain value or a stored record sent out as it is → an outbound mapping that names each field.
- ❌ A catch-all arm returning a neutral value "to be safe" → an exhaustive match, so the new case is found where it's added.
- ❌ Logging an error and passing it on "for visibility" → pass it on; whoever handles it reports it.
- ❌ A vendor's error type checked in the domain → translated by the adapter that calls the vendor.

### Testing

- ❌ A test named for the function it calls, such as "create order" → named for the behaviour: "refuses an order with no lines".
- ❌ A table row with a flag that steers the test down another branch → a test of its own; the table holds cases that differ by data alone.
- ❌ A test written beside a fix and never run against the code before it → see it fail first, then pass.

### Quality

- ❌ Raising a complexity limit, or adding a file to the ignore list, to clear a finding → change the code until it passes.
- ❌ A suppression with no rule named, or no reason → name both, or fix the finding.
- ❌ Something the project relies on, made by hand → a committed set-up script that makes it.
- ❌ A rename by blind search-and-replace → the type-aware rename, then a search for the references it can't see.

## Related

- [chestertons-fence](../chestertons-fence/SKILL.md) — understand why something exists before changing or removing it. Use when modifying, deleting or cleaning up existing code, config, branches, files, dependencies or infrastructure, or when something looks unused, dead or wrong.
