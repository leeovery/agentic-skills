---
name: principles-testing
description: Tests and the code that supports them, in any language; the product's care for test code, a failing test for every rule, one behaviour per test named as that behaviour, builders over shared fixtures, and coverage read as a map and never set as a target. Use when writing or changing tests, fakes, builders, factories or seeders, or judging whether tests are strong enough.
---

# Testing Principles

Tests and the code that supports them are product code: reviewed, refactored and kept as carefully as what they test. Every rule has a test that fails when the rule goes, each test checks one behaviour and says which in its name, and its input shows only what the test is about.

## Rules

- **Give tests and their support code the product's care.** Helpers, fakes, builders, factories, seeders, migrations and set-up scripts are reviewed, refactored and dried up, and something new goes where it belongs, never appended to the nearest file, because it is all code the next change has to read and trust.
- **Give every rule a test that fails when the rule goes, and see every guard fail once,** so no rule goes untested and no test is one that can't fail.
- **Test one behaviour per test, named as that behaviour in a sentence,** so the failing test's name is the first line of the bug report. Use a table of cases only when the cases differ by data alone.
- **Build each test's input with a builder or a factory state that shows only what the test is about,** never a fixture shared across tests or every field spelled out, so a reader sees what matters and a shared change breaks nothing unrelated.
- **Read coverage to find what nothing runs, and never set it as a target or a gate,** because a target gets met by tests that check nothing.

## Anti-patterns

- ❌ A test named for the function it calls, such as "create order" → named for the behaviour: "refuses an order with no lines".
- ❌ A table row with a flag that steers the test down another branch → a test of its own; the table holds cases that differ by data alone.
- ❌ A test written beside a fix and never run against the code before it → see it fail first, then pass.

## Related

- [principles](../principles/SKILL.md) — the house way, and how a framework skill's rule ranks against these.
- [principles-code](../principles-code/SKILL.md) — the pure core a test checks without a store, and the seams a fake stands in for.
- [principles-quality](../principles-quality/SKILL.md) — the gates the suite runs in.
