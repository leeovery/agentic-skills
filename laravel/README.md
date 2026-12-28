<div align="center">

# 🧱 Laravel Skills

**Opinionated Laravel patterns for AI coding agents**

Architecture, data, the HTTP layer, sign-in, Inertia, jobs, testing and tenancy,
<br>refined over 20 years in the industry and 10+ years with Laravel.

[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](../LICENSE)
[![Laravel 12 | 13](https://img.shields.io/badge/Laravel-12%20%7C%2013-FF2D20.svg)](https://laravel.com)
[![Tests: Pest](https://img.shields.io/badge/tests-Pest-F472B6.svg)](https://pestphp.com)

[Installation](#installation) · [Skills](#skills) · [All plugins](../README.md)

</div>

---

**These are opinionated.** They represent how I build Laravel applications — action-oriented architecture, strict typing, explicit DTOs, and a relentless focus on maintainability. They won't be for everyone, and that's okay.

**This is a work in progress.** As I use these skills in real projects, I'm continuously refining them. Expect updates as patterns evolve and edge cases reveal themselves.

Each skill states its rules with the reason behind them, and keeps situational techniques in a "reach for these when the situation calls for it" section, so an agent applies them only when that situation arises.

## Installation

### agntc (recommended)

```bash
npx agntc@latest add leeovery/agentic-skills/laravel
```

This adds the [engineering](../engineering/) plugin too: the principles that apply whatever the code is written in. `--alone` leaves it out. An update never adds it, so a project that already has this plugin adds that one itself.

Remove this plugin with `npx agntc@latest remove leeovery/agentic-skills/laravel`. The engineering plugin stays until you remove it.

### Vercel Skills CLI

This CLI doesn't bring the engineering plugin, so add both:

```bash
npx skills add leeovery/agentic-skills/laravel
npx skills add leeovery/agentic-skills/engineering
```

## Skills

### Foundation

| Skill | Description |
|-------|-------------|
| [**laravel-architecture**](skills/laravel-architecture/) | The map: which kind of class does which job, and where it lives |
| [**laravel-quality**](skills/laravel-quality/) | Strict types, Pint, Rector, Larastan at level 8, Pest type coverage and architecture tests; Vite+ formats each commit |

### Core Patterns

| Skill | Description |
|-------|-------------|
| [**laravel-actions**](skills/laravel-actions/) | Every domain operation is an invokable action; entry points only call one |
| [**laravel-dtos**](skills/laravel-dtos/) | spatie/laravel-data DTOs filled by explicit, typed mapping, usually through transformers |
| [**laravel-enums**](skills/laravel-enums/) | Backed enums for every fixed set of values, with behaviour on the case |
| [**laravel-value-objects**](skills/laravel-value-objects/) | Immutable value objects with their own casts |
| [**laravel-state-machines**](skills/laravel-state-machines/) | spatie/laravel-model-states for statuses whose transitions have rules or side effects |

### HTTP Layer

| Skill | Description |
|-------|-------------|
| [**laravel-controllers**](skills/laravel-controllers/) | Controllers that call one action and return JSON resources or Inertia pages; index query classes |
| [**laravel-validation**](skills/laravel-validation/) | Form Requests that only validate, tested with endpoint datasets |
| [**laravel-routing**](skills/laravel-routing/) | A route file per surface, explicit named routes, public-id binding, `->can()` on every route |
| [**laravel-inertia**](skills/laravel-inertia/) | What an Inertia front end adds to the react plugin: Wayfinder routes imported by name, forms with server-only validation, and the Laravel changes to the Vite config |
| [**laravel-auth**](skills/laravel-auth/) | Sign-in that ends every session when trust changes and reveals no accounts; Socialite linking; Fortify for the flows it keeps |

### Data Layer

| Skill | Description |
|-------|-------------|
| [**laravel-models**](skills/laravel-models/) | Model structure, attributes, casts, relationships and public ids |
| [**laravel-query-builders**](skills/laravel-query-builders/) | A custom Eloquent builder per model for every reusable query |
| [**laravel-database**](skills/laravel-database/) | Migrations that change only the schema, seeders per environment through factories, and a dev database `composer db:fresh` always rebuilds |

### Infrastructure

| Skill | Description |
|-------|-------------|
| [**laravel-providers**](skills/laravel-providers/) | Named provider methods, booters, model defaults, helpers and env templates |
| [**laravel-jobs**](skills/laravel-jobs/) | Jobs, events and queued listeners as thin wrappers around actions |
| [**laravel-policies**](skills/laravel-policies/) | Policies that answer from permissions and ownership, never state |
| [**laravel-services**](skills/laravel-services/) | Third-party integrations as a manager, drivers, Saloon, a facade and a deferred provider |
| [**laravel-exceptions**](skills/laravel-exceptions/) | Domain exceptions with named factories, their status codes and reporting |

### Enterprise

| Skill | Description |
|-------|-------------|
| [**laravel-multi-tenancy**](skills/laravel-multi-tenancy/) | Multi-tenant apps on stancl/tenancy v4 |
| [**laravel-packages**](skills/laravel-packages/) | Extracting infrastructure into a package with package-tools, a shipped fake and Testbench |

### Event Sourcing

Early: it holds the decisions made so far, and will be rewritten for a house event-sourcing library.

| Skill | Description |
|-------|-------------|
| [**laravel-event-sourcing**](skills/laravel-event-sourcing/) | Aggregates that are their own state machine, with projectors and reactors, on spatie/laravel-event-sourcing |

### Testing

| Skill | Description |
|-------|-------------|
| [**laravel-testing**](skills/laravel-testing/) | Pest style, HTTP feature tests, factories, fakes and the test environment |
