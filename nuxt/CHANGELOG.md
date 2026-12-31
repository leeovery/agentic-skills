# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.2.13] - 2026-12-31

🔧 Changed

- Nuxt architecture guidance no longer bans `interface`, preferring `type` only where either will do, and its examples use interfaces for shapes that extend another.

## [0.2.12] - 2026-12-31

✨ Added

- Installing the Nuxt plugin with agntc now brings in the TypeScript plugin too, for types, names and code outside components — existing installs need to add it themselves, as updating won't.

🔧 Changed

- Nuxt guidance now defers to the TypeScript skill on anything it doesn't settle itself, while keeping Nuxt's own conventions for things such as class-based enums and shared state through composables.
- Code examples now declare types with `type` instead of `interface`, in line with the TypeScript skill.

## [0.2.11] - 2026-12-30

✨ Added

- Nuxt component guidance on keeping each component to one job, covering when to split it and where each piece goes, with a worked example.

## [0.2.10] - 2026-12-30

The Nuxt skills now match current library versions and give examples that work with the shared layers.

✨ Added

- Setup guidance for the plugins a new app needs — without them, API requests go to the wrong address, toasts don't show and validation errors can't be read.

🐛 Fixed

- Form examples now match the real form component, showing errors on fields by name and dropping an unneeded submit-button workaround.
- Error-handling guidance no longer tells apps to override error codes the layers already handle, which lost the handler and broke form errors.
- Query, page and component examples now use returned data, pagination, modals and slideovers the way the layers provide them.
- Repository examples now turn custom-method responses into models and use the correct hydrator import.
- Auth examples use the current Sanctum names and correct permission checks, including "any of" versus "all of" and the admin bypass.
- Testing guidance now covers the Nuxt test environment, MSW 3, how Nuxt UI controls render and the correct reCAPTCHA test keys.
- Cloudflare and server-data guidance uses current NuxtHub commands and D1 limits, and explains the build settings needed for migrations and local deploys.
- SEO and image guidance follows SEO module 6 and warns that the default image provider does nothing on Cloudflare Workers.
- Table, select and enum examples use current Nuxt UI types and properties, and the enum methods the layers actually have.
- Layer guidance now correctly explains layer names, override order, paths and the `giget` dependency needed for remote layers.
- Configuration examples use the current TypeScript and Tailwind setup, with `app.config.ts` inside `app/`.
- Font and colour guidance now reflects Nuxt Fonts 1, what `@theme static` does and the full set of shades a custom colour needs.
- Realtime examples use the correct presence events, message data and imports.
- Zod and server-error examples use the current Zod 4 and Nuxt syntax.

## [0.2.9] - 2026-12-28

✨ Added
- Adding the Nuxt plugin with `npx agntc@latest add` now brings the engineering plugin with it — use `--alone` to leave it out, and add it yourself if you already have the Nuxt plugin, as updates won't.

