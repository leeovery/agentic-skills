# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.2.10] - 2026-12-30

The Python skills now target Python 3.15 and current tooling.

🔧 Changed
- New applications and scripts start on Python 3.15 instead of 3.14, while libraries keep their 3.11 floor.
- Project setup and configuration examples move to current tool versions, including uv 0.14, ruff 0.17, pyrefly 1.5 and import-linter 2.18.
- Mappings inside value objects are now written as `frozendict` rather than tuples of pairs.
- Slow command start-up is now tackled with `lazy import` at the top of the module instead of imports moved inside functions.
- The drop-in configuration uses import-linter's new `ignored_imports` and `unmatched_ignored_imports_alerting` names.
- The import-time guard now accepts `frozendict` and `sentinel` calls at module level.
- Mutation testing guidance covers running mutmut natively on Windows and avoiding a Python 3.15 failure in tests that start process pools.

🐛 Fixed
- Standalone script setup now adds the release cooldown before any dependency, avoiding a failing `uv lock --script`.
- Snapshot testing guidance now says to run `pytest --snapshot-update` to create a snapshot, as a first test run fails without writing one.

## [0.2.9] - 2026-12-28

✨ Added

- The Python plugin now brings the engineering plugin with it when added with agntc — `--alone` leaves it out, and existing installs must add engineering themselves, as an update won't.

