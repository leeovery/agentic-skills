# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.1.3] - 2026-12-30

🔧 Changed

- The OpenTofu modules skill now handles a second region in the same account by setting `region` on the resource from an input, keeping `configuration_aliases` for a second account — no second provider needed.

## [0.1.2] - 2026-12-30

The OpenTofu modules skill is now written for OpenTofu 1.13 and Terragrunt 1.2.

🔧 Changed

- The OpenTofu modules skill now targets OpenTofu 1.13 and Terragrunt 1.2 — its guidance drops older version notes and reconfirms the known issue with null outputs on these versions.
- A unit that needs its own provider is now shown leaving out the shared provider file, rather than replacing the generated one.

## [0.1.1] - 2026-12-28

✨ Added
- Installing the OpenTofu plugin with agntc now adds the engineering principles plugin too — `--alone` leaves it out, and existing projects need to add it themselves, as updating won't.

## [0.1.0] - 2026-12-17

Initial release.
