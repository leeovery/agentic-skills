# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.2.9] - 2026-12-15

🔧 Changed

- The laravel-enums skill now points to the leeovery/enums package instead of henzeb/enumhancer for comparison helpers, labels and dropdowns, and tells the agent to write `is{Case}()` predicates as real methods, since the package has no magic calls.

