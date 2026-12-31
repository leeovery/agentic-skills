# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Agentic Skills — a collection of opinionated development skills for AI coding agents. Installable via [agntc](https://github.com/leeovery/agntc). Skills work with any agent supporting the SKILL.md format (Claude Code, Codex, Cursor).

## Project Structure

```
laravel/                   # Laravel skills plugin
  agntc.json              # Plugin config — declares supported agents, and in `with` the plugins that install with it
  README.md               # Plugin-specific documentation
  .mint.toml              # Makes the plugin a mint releasable, released on its own
  release                 # Shim that runs `mint release` for this plugin
  CHANGELOG.md            # Written by mint at each of the plugin's releases
  skills/                 # 24 Laravel skills (SKILL.md, plus references/ where needed)
nuxt/                      # Nuxt skills plugin
  agntc.json
  README.md
  .mint.toml
  release
  skills/                 # 18 Nuxt skills (SKILL.md, plus references/ where needed)
typescript/                # TypeScript skills plugin, for the code outside an app's components
  agntc.json
  README.md
  .mint.toml
  release
  skills/                 # 1 TypeScript skill (SKILL.md, plus references/ where needed)
react/                     # React skills plugin
  agntc.json
  README.md
  .mint.toml
  release
  skills/                 # 2 React skills (SKILL.md, plus references/ where needed)
go/                        # Go skills plugin
  agntc.json
  README.md
  .mint.toml
  release
  skills/                 # 8 Go skills (SKILL.md, plus references/ where needed)
python/                    # Python skills plugin
  agntc.json
  README.md
  .mint.toml
  release
  skills/                 # 9 Python skills (SKILL.md, plus references/ where needed)
opentofu/                  # OpenTofu skills plugin
  agntc.json
  README.md
  .mint.toml
  release
  skills/                 # 1 OpenTofu skill (SKILL.md, plus references/ where needed)
engineering/               # Engineering skills plugin, above every framework and language
  CLAUDE.md               # The strict bar a principle must meet: read before adding or changing one
  agntc.json
  README.md
  .mint.toml
  release
  skills/                 # 2 engineering skills: engineering-principles and chestertons-fence (SKILL.md each)
design/                    # Design skills plugin, for any project with a UI
  agntc.json
  README.md
  .mint.toml
  release
  skills/                 # 6 design skills (SKILL.md, plus references/ where needed)
.mint.toml                # mint config read by `mint commit` (the root never releases)
CHANGELOG.md              # History up to v0.2.8, when the plugins shared one version
```

This is an agntc **collection** — no root `agntc.json`. Each subdirectory with its own `agntc.json` is an independently installable plugin. Each plugin for code names `engineering` in its `with`, so agntc 0.8.0 and later installs that too; `design` doesn't, as it's used with no code. `react` and `nuxt` name `typescript` as well: agntc doesn't follow what a companion names, so a plugin lists all it brings.

## Commands

### Release

Each plugin is released on its own with [mint](https://github.com/leeovery/mint), as a releasable: AI release notes from the diff of its folder alone, an entry in its own `CHANGELOG.md`, an annotated tag such as `laravel/v0.2.9`, one atomic push, then the GitHub release. No CI is involved. agntc 0.7.0 and later reads each plugin's own tags, so an install follows only its plugin's releases. Release only a plugin that changed. The root never releases: mint refuses it.

Each plugin's `release` script works from anywhere in the repo:

```bash
laravel/release            # Patch release of the Laravel plugin (default)
laravel/release -m         # Minor release
laravel/release -M         # Major release
laravel/release -d         # Dry run (prints the plan, changes nothing)
laravel/release --no-ai    # Skip the AI notes and use the commit subjects
```

`nuxt/release`, `typescript/release`, `react/release`, `go/release`, `python/release`, `opentofu/release`, `engineering/release` and `design/release` take the same flags.

## Development Notes

- No source code — this is a documentation-only collection
- Version is tag-only (no version file) — mint reads each plugin's version from its own tags, such as `laravel/v0.2.8`
- Each plugin has its own version. Up to v0.2.8 the four plugins shared one, under plain `v` tags. Those four plugins' own tags start at `<plugin>/v0.2.8`, on the v0.2.8 commit; a plugin added later starts at its first release
- Commits are Conventional Commits scoped to the skill, e.g. `docs(laravel-dtos): ...`
- A new plugin needs its own `agntc.json` (with `"with": ["engineering"]` where it's for code) and README, a `.mint.toml` and `release` from `mint init` run in its folder, a row in the root README's plugin table, and an entry in the structure above. Versioned agntc installs reach it only after its first release, and read `with` from the release they install

## Skill Conventions

- Each skill is a directory with a `SKILL.md` entry point and an optional `references/` subdirectory
- Frontmatter holds `name` (matching the directory) and `description` (what the skill covers, then when to use it). It must parse as YAML: a plain-scalar description can't contain `: `, so reword it or quote it
- `SKILL.md` stays short enough to read in full; long material goes into `references/`, and the skill says when to read each file
- agntc installs a skill inside the project, references included, so a reference a project's own lint or type check would read as source (TypeScript, JavaScript, a tsconfig) ships as a code block in a `.md` file
- Skills are written for the latest stable versions of what they cover, and carry nothing for older ones: `engineering-principles` says what an agent does in a project on older versions. Whenever a skill changes, check what it names against today's releases, and run any config or file people copy, never only read it
- Examples use neutral names, never a real project's
- Skills never name the repository's owner. They are public and installable by anyone, so they read the same for whoever uses them: "the person", "the user" or "the house", never a name. The preferences stay the owner's; the text doesn't say whose they are
- The Laravel skills share one shape: a thesis paragraph, `## Rules` (each with its reason), `## Example`, `## Reach for these when the situation calls for it` (situational techniques, trigger first), `## Anti-patterns`, `## Related`. They link to another skill's `SKILL.md`, never into its `references/`
