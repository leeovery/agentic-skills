---
name: principles-code
description: How code reads, where it lives, its types and its errors, in any language; blocks named for what they do, a pure core and pipelines over loops, one job and one owner per unit, seams around vendors' APIs, data parsed at the edge, values checked where they're built, matches that cover every case, and errors that fail loudly and are handled once. Use when writing or changing code, deciding where it lives, taking in data from outside, or creating, handling or translating an error.
---

# Code Principles

Code reads as a statement of what happens, in the domain's words: functions with one job each, pure calculations at the core, the reads and writes around them, and every rule in one place. Data from outside is parsed once at the edge into typed values, checked where they're built, and an error fails loudly, is reported once and reaches callers in the code's own terms.

## Rules

### Shape

- **Name a block by what it does.** A block that needs a comment to say what it does becomes a function named in the domain's words, so a caller reads as a statement of what happens.
- **Write a pipeline or a fluent chain over a loop where the language has them and the chain reads as a statement of what happens.** The code then says what it produces rather than how it steps; a loop stays where it reads better, such as one that exits early or awaits each step in turn, and in a language whose idiom is the loop.
- **Keep calculations pure and push the reads and writes to the edges of an operation.** A calculation takes loaded values and returns a result with no side effects, and the operation loads, decides through those calculations, then writes, so the decision is tested without the reads and writes around it.
- **A doc comment on a public API says what it does for its callers; every other comment says why:** a constraint, or something that looks wrong and was proven right. Never the agent's context ("as requested") or the change, because the commit holds that and a comment about it is wrong by the next one.

### Structure

- **Give each unit one job, and split by job, never by length.** Never invent a grab-bag module, such as `utils`, `helpers` or `common`, for your own code, because a grab bag gives code no reason to live anywhere else. A folder a framework or tool owns stays where it is.
- **Give every rule one owner.** A second caller calls the owner, and a copy in code the task touches is lifted into it, never patched where it sits, because two copies drift. A copy outside the task is reported, not changed.
- **Put each vendor's API or SDK behind a seam you own,** shaped by what your code calls, and never fake the vendor's own types, so the vendor's next release changes one adapter.
- **Add no abstraction until something uses it:** no abstract type over a single implementation until a second implementation or a test's fake needs one, and no empty unit or folder for later, because unused indirection costs every reader and saves none.

### Types

- **Parse outside data once, at the edge, into typed values,** through one parser per source, so untyped data never reaches the domain. A schema or a deserialiser counts as that parser. Send data out through a shape of its own that names each field, never a domain value as it is, so a new field never ships unseen.
- **Whatever builds a value checks its rules,** so there is no separate validate call for a caller to forget.
- **Let the compiler or checker prove a match covers every case,** so a new case fails loudly at every match. Where it can't, the only default arm fails, with an assert-never, an error or a panic; never a default that handles a case quietly. A set an outside system owns is the exception, since it may grow without us.

### Errors

- **Fail loudly.** A required value that's missing or bad fails at the earliest point, never covered by a quiet default, an empty fallback or a swallowed error that lets the code carry on wrong. A default that is the real, chosen value is fine.
- **Handle each error once:** handle it or pass it on, never log it and pass it on, so one failure makes one report.
- **Translate a vendor's error into your own in the adapter that calls the vendor,** keeping the original as its cause, so callers depend on your errors and not a vendor's.

## Anti-patterns

- ❌ A flag or a status field recording whether a value has been validated → the check made where the value is built.
- ❌ A domain value or a stored record sent out as it is → an outbound mapping that names each field.
- ❌ A catch-all arm returning a neutral value "to be safe" → an exhaustive match, so the new case is found where it's added.
- ❌ Logging an error and passing it on "for visibility" → pass it on; whoever handles it reports it.
- ❌ A vendor's error type checked in the domain → translated by the adapter that calls the vendor.

## Related

- [principles](../principles/SKILL.md) — the house way, and how a framework or language plugin's skill ranks against these.
- [principles-testing](../principles-testing/SKILL.md) — testing the rules these shapes make testable.
- [principles-quality](../principles-quality/SKILL.md) — the gates that hold them.
