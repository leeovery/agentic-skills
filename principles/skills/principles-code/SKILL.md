---
name: principles-code
description: How code reads, where it lives, its types and its errors, in any language; declarative and functional shape, immutable values, one job and one owner per unit, seams around outside services, data parsed at the edge, values that can't be built invalid, and errors that fail loudly and are handled once. Use when writing or changing code, deciding where it lives, taking in data from outside, or raising, catching or translating an error.
---

# Code Principles

Code reads as a statement of what happens, in the domain's words: small functions with one job each, pure calculations at the core, the reads and writes around them, and every rule in one place. Data from outside is parsed once at the edge into values that can't be invalid, and an error fails loudly, is reported once and reaches callers in the code's own terms.

## Rules

### Shape

- **Write declarative code.** Short functions named in the domain's words, so a caller reads as a statement of what happens; a block that needs a comment to say what it does becomes a function whose name says it.
- **Write a pipeline or a fluent chain over a loop where the language has them and the chain reads as a statement of what happens.** The code then says what it produces rather than how it steps; a loop stays where it reads better, such as one that exits early, and in a language whose idiom is the loop.
- **Keep calculations pure and push the reads and writes to the edges of an operation.** A calculation takes loaded values and returns a result with no side effects, and the operation loads, decides through those calculations, then writes, so the decision is tested without the store or service behind it.
- **Never change a value type once it is built,** whether a value object, a DTO or a domain value. An operation that would change one returns a new one, so nothing changes under whoever holds it. A framework's own state, such as reactive state or an ORM model, isn't a value and stays as the framework has it.
- **"Functional" means a pure core and pipelines over loops, and nothing past them,** so the word asks for the same thing in every language.
- **Comment the why:** a constraint, or something that looks wrong and was proven right. Never what the code does, the agent's context ("as requested") or the change, because the commit holds that and a comment about it is wrong by the next one.

### Structure

- **Give each unit one job, and split by job, never by length.** Group units by domain, never under a grab-bag name such as `utils`, `helpers` or `common`, because a grab bag gives code no reason to live anywhere else.
- **Give every rule one owner.** A second caller calls the owner, and a copy you find is lifted into it, never patched where it sits, because two copies drift.
- **Put each outside service behind a seam you own,** shaped by what your code calls, and never fake the vendor's own types, so the vendor's next release changes one adapter. Whether the caller or the service declares the seam is the language's call.
- **Add no abstraction until something uses it:** no interface before a second implementation or a test's fake needs one, and no empty unit or folder for later, because unused indirection costs every reader and saves none.

### Types

- **Parse outside data once, at the edge, into typed values,** mapped by one explicit function per source, and map outbound data field by field, so request payloads, untyped maps, raw rows and vendor types never reach the domain and a new field never ships unseen.
- **Make invalid values impossible to build.** The constructor or a named parse function checks every rule, so there is no separate validate call for a caller to forget.
- **Match exhaustively, with no default or catch-all arm,** so a new case fails loudly at every match. A set an outside system owns is the exception, since it may grow without us.

### Errors

- **Fail loudly.** A missing or bad value fails at the earliest point, config at start, never with a quiet default, an empty fallback or a swallowed error that keeps the program running wrong.
- **Handle each error once:** handle it or pass it on, never log it and pass it on, so one failure makes one report.
- **Translate an error into your own at a boundary you own,** keeping the original as its cause, so callers depend on your errors and not a vendor's.

## Anti-patterns

- ❌ A flag or a status field recording whether a value has been validated → a type that can only hold a valid value.
- ❌ The domain object or the stored record sent to the wire as it is → an outbound mapping that names each field.
- ❌ A catch-all arm returning a neutral value "to be safe" → an exhaustive match, so the new case is found where it's added.
- ❌ A catch that logs the error and throws or returns it again "for visibility" → pass it on; whoever handles it reports it.
- ❌ A vendor's error type checked in the domain → translated by the adapter that calls the vendor.

## Related

- [principles](../principles/SKILL.md) — the house way, and how a framework skill's rule ranks against these.
- [principles-testing](../principles-testing/SKILL.md) — testing the rules these shapes make testable.
- [principles-quality](../principles-quality/SKILL.md) — the gates that hold them.
