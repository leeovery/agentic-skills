# Authoring the engineering plugin

The principles load in every project, whatever its language or framework. A principle that reads wrong in one stack misleads every session there, and costs more than the gap it would fill. So the bar is strict.

## What earns a place

- **It holds cleanly in a Go CLI, a Rust library, TypeScript, React, Vue and Laravel alike.** Check every new or reworded rule against all six before it goes in. One that holds in most stacks but not all belongs in the framework or language plugins, never here.
- **If in doubt, leave it out.** A principle has to earn its place. A gap is closed by the project or a framework skill; a wrong principle has to be unlearned in every project.
- **It's a preference, not knowledge.** Nothing a capable agent already does goes in, however true.
- **The owner decides.** A new principle, or a change to one, is proposed to the repository's owner with its check against the six stacks. It never goes in on a session's say-so or because another project ran into something.

## How a principle is worded

- **Name the thing, never one stack's form of it.** Words carry a stack's assumptions. "ORM rows never reach the domain" reads against Laravel, where Eloquent models are the domain; the rule was about untyped data, so it says "untyped data". "Stops the program" reads wrong for a library, which returns its error, so it says "fails at the earliest point". Say "function" and "unit", not "method" and "class".
- **No language or framework named in a rule, and no example that favours one.** Leave an example out rather than pick a language.
- **A framework that departs from a principle on purpose says so in its own skill's reason.** The departure never goes in here as an exception.
- **No link to a framework plugin.** This plugin installs without any of them, so a link out breaks wherever the other isn't installed.
