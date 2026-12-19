---
name: chestertons-fence
description: Apply the Chesterton's Fence principle; understand why something exists before changing or removing it. Use when modifying, refactoring, deleting, or "cleaning up" existing or legacy code, config, branches, files, dependencies, or infrastructure; or when something looks unused, dead, redundant, or wrong.
---

# Chesterton's Fence

> "Do not remove a fence until you know why it was put up."

Before you change, delete, or "clean up" something that **already exists**, establish *why it's there*. Existing code/config/infra is presumed to encode a reason — a past bug, an edge case, a dependency, a deliberate trade-off — even when it looks pointless. The burden is on you to understand it before touching it.

## When this applies
- Removing or refactoring code you didn't write, or legacy code.
- Deleting anything — files, branches, config, flags, dependencies, "dead" code.
- Anything that looks unused, redundant, odd, or wrong. **"Why is this here?" is the trigger to investigate, not a licence to remove.**
- (Pure greenfield code has no fence — this principle is about *existing* systems.)
- (A removal the task asks for, or one the compiler or linter forces, such as an unused import or dead code, needs no investigation.)

## What to do
1. **Find the reason.** Read the history (`git blame`/`log`), linked issues/PRs, tests, comments, and callers. Ask: what breaks if this is gone? Why was it added?
2. **If you understand it and the reason no longer holds** → change/remove it, and state *why it's now safe* to do so.
3. **If you can't explain why it's there → don't touch it.** Surface it: "this looks X, but I can't confirm why it exists — keep it, or shall I investigate?" Never remove on the assumption it's pointless.
4. **Don't touch what you don't recognise.** Anything outside the task's scope — unrelated branches, other features' code, unfamiliar systems — stays untouched unless the user confirms. Calling out explicitly what you're *not* changing, and why, is good practice.

The failure mode this prevents: confidently deleting something whose purpose you didn't see, and silently reintroducing the bug it was quietly preventing.

## Related

- [engineering-principles](../engineering-principles/SKILL.md) — the house's engineering principles, which apply together whenever code is written. Use before writing, changing or reviewing code, or tests, in any language.
