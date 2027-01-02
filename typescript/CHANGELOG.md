# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.1.2] - 2027-01-02

🔧 Changed

- The TypeScript architecture skill now says where an import cycle most often starts — a type left in the parent that first needed it.

## [0.1.1] - 2026-12-31

The TypeScript skill now prefers one form of type or function without forcing it where the other does the job better.

🔧 Changed

- `interface` is no longer banned — `type` is preferred where either will do, `interface` where it does the job better, and the skill no longer calls for a lint rule enforcing `type`.
- The `function` preference now covers named functions at the top of a module, with arrows preferred elsewhere, including inside other functions.
- Types and functions already written the other way are left as they are.
- `#` private fields are now allowed where a member must stay hidden while the program runs, with `private` still used otherwise.

## [0.1.0] - 2026-12-31

Initial release.
