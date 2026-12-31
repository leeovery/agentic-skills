---
name: nuxt-architecture
description: Foundational architecture for Nuxt 4 + Vue 3 + Nuxt UI applications. Use when starting new projects, understanding project structure, or making architectural decisions about directory organization, technology choices, and pattern selection.
---

# Nuxt Architecture

Domain-driven, type-safe, composable-first architecture prioritizing separation of concerns.

## Core Philosophy

**[philosophy.md](references/philosophy.md)** - Foundational principles, separation of concerns, when to use each pattern

## Beside the TypeScript Skill

The typescript plugin's `typescript-architecture` holds here for whatever these skills don't settle: `type` where either it or `interface` will do, fixed values in capitals, one-way imports, late answers, scripts and tests. Nuxt keeps its own way in these:

- files grouped by kind (`components/`, `composables/`, `enums/`), with `features/` by subject
- default exports, and file names, as each skill gives them
- enums as classes, and the names in `constants/`
- arrow functions in `<script setup>`, composables and `utils/`
- state shared through a composable, not a store

## Project Structure

**[structure.md](references/structure.md)** - Directory layout, naming conventions, file organization (admin / SaaS app shape)

**[marketing-site-shape.md](references/marketing-site-shape.md)** - Page-centric structure for marketing sites: what NOT to use (models, repos, features), `shared/utils/` for client + server validation, client-only plugins for DOM effects, when to stay flat

## Technology Stack

| Layer | Technology |
|-------|------------|
| Framework | Nuxt 4 (SPA mode, SSR disabled) |
| UI | Vue 3 Composition API |
| Components | Nuxt UI v4 + Tailwind CSS 4 |
| State | Composables with `ref`/`useState` |
| HTTP | Custom fetch via Sanctum/ofetch |
| Auth | Laravel Sanctum (`nuxt-auth-sanctum`) |
| Real-time | Laravel Echo (`nuxt-laravel-echo`) |

## Standard Layout

```
app/
├── components/     # Vue components by type (Tables/, Forms/, Modals/)
├── composables/    # Custom Vue composables
├── constants/      # channels.ts, events.ts, permissions.ts
├── enums/          # TypeScript enums with behavior
├── features/       # Domain modules (queries/, mutations/, actions/)
├── models/         # Domain model classes
├── pages/          # File-based routing
├── repositories/   # Data access layer
├── types/          # TypeScript definitions
└── values/         # Value objects
```

## Pattern Flow

```
Component → Action → Mutation → Repository → API
              ↓
         Query (reactive data fetching)
```

Actions orchestrate business logic. Mutations handle pure API calls. Queries provide reactive data. Repositories abstract API access.
