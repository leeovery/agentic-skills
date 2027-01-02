# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.2.11] - 2027-01-02

🔧 Changed

- The `go-quality` package-size guard now asks for an oversized package to be split before it is listed as an exception — a listed package either names the job to come out next, with room only for fixes and a limit that never rises, or the one job it was read and found to do.

## [0.2.10] - 2026-12-31

The Go skills now have your agent plan packages before writing code and catch any that outgrow their job.

✨ Added

- Package planning in `go-architecture` — before a program or a new subject is coded, each subject gets its own package, with any central coordinator holding none of their rules.
- Guidance on outgrown packages — warning signs, safe steps for splitting one before the next feature goes in, and a source guard that questions any package past 3,000 lines.
- Guidance on long error mappings in `go-errors` — more than two or three errors go in one `switch`, using a small `errtype.Is` helper where only the error's type matters.

## [0.2.9] - 2026-12-28

✨ Added
- The Go plugin now brings the engineering principles with it when added through `agntc` (`--alone` leaves them out) — updates don't add them, so existing projects need to add the engineering plugin themselves.

