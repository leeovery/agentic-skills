# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.1.2] - 2026-12-17

🔧 Changed
- The principles skill now states one precedence order — the project's settled way, then a plugin's skill, then a principle — and the narrower of two overlapping plugins' skills wins.

## [0.1.1] - 2026-12-17

Principles now defer to an existing project's settled way and stay within the task's scope.

### 🔧 Changed

- In an existing codebase the project's settled way now wins over the house's, and changing it must be proposed as its own change, never made in passing.
- Work stays in the task's scope — copies of a rule, old idioms and failing gates found outside the code the task touches are reported, not changed.
- Framework and language plugin skills now outrank a principle wherever they apply, not only "inside their framework".
- Chesterton's fence no longer asks for investigation before a removal the task requests or a compiler or linter forces, such as an unused import.
- Exhaustive matching is now proved by the compiler or checker where it can, and otherwise the only default arm must fail rather than handle a case quietly.
- Parsing outside data is now satisfied by a schema or deserialiser, and outbound data goes through its own shape that names each field.
- Constructors and other value builders must check the value's rules, replacing the stricter "make invalid values impossible to build" wording.
- "Fail loudly" now applies to required values and allows a default that is the real, chosen value.
- Gates are now required where a tool can check the rule, not for every rule that must always hold.
- Renames use a type-aware rename where the language has one, followed by a search for references it can't see, such as strings, templates and config.
- Comment guidance now distinguishes doc comments on public APIs, which say what the API does for callers, from other comments, which say why.
- Test guidance now asks that each new test be seen failing before it passes, and that input be built from defaults rather than shared.
- Grab-bag modules such as `utils` are discouraged only in your own code; folders a framework or tool owns stay where they are.
- Seams and error translation are now framed around a vendor's API or SDK and the adapter that calls it.
- Principle wording is now stack-neutral, with Laravel-flavoured and other stack-specific terms removed.

### 🗑️ Removed

- The strict-types rule is gone.
- The rule against changing value types once built is gone.
- The "functional" rule is gone.

## [0.1.0] - 2026-12-19

Initial release.
