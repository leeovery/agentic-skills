# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.3.6] - 2027-01-02

🐛 Fixed

- The React tooling skill's lint setup now turns `import/default` off, so Vite's `?url` imports are no longer refused.

## [0.3.5] - 2026-12-31

🔧 Changed

- The React lint setup no longer forbids `interface` — you can use either `interface` or `type`.

## [0.3.4] - 2026-12-31

The React plugin now brings TypeScript guidance for the code outside your components.

✨ Added

- Installing the React plugin with `agntc` now adds the `typescript` plugin for code outside your components — if you already have the React plugin, add `typescript` yourself, as updating won't.

🔧 Changed

- The React lint setup now requires `type` rather than `interface`, except in `.d.ts` files.
- The React lint setup's import-cycle rule now also catches cycles made of type imports.

## [0.3.3] - 2026-12-30

React components written with these skills now stay small, with each one doing a single job.

✨ Added

- Guidance on component shape in `react-components`, with a worked example — it says when to split a component and where its state, logic and tests belong.

🐛 Fixed

- The React lint setup in `react-tooling` no longer refuses a `switch` that covers every case — the type check now catches missing returns instead.

## [0.3.2] - 2026-12-30

🔧 Changed

- React tooling tells the agent to query browser tests through the `screen` returned by `render`, as the testing-library lint rules flag `page.getBy...`.
- The Vite config template drops `extends: true` from its test projects, since each project takes the root config's plugins without it.
- The `tsconfig.json` guidance now says path aliases need a leading `./`, as in `./src/*`.
- The steps for moving to plugin-react's own React Compiler option now include installing `oxc-transform-react`.

🐛 Fixed

- Browser tests set up with React tooling no longer risk a flaky second copy of React when a test first imports `lucide-react`.
- The React Compiler setup now lists `@babel/core` among the packages it needs.

## [0.3.1] - 2026-12-28

✨ Added

- Installing the React plugin with agntc now adds the engineering plugin too, giving you its language-independent principles — `--alone` leaves it out, and existing installs must add it by hand, as an update won't.

## [0.3.0] - 2026-12-26

✨ Added

- The `react-components` skill now holds Tailwind classes to your design's tokens, covering stylesheet setup, a `cn` that knows your token names, and tests that catch classes that don't fit.
- The `react-tooling` skill now has tests that depend on layout, focus or CSS run in real browsers, with the setup to do it and a fix for failures that look like flaky tests.
- The `react-tooling` skill now covers walling a folder off from React or the rest of the app, with lint rules, a separate type check and a test that the walls hold.
- The `react-components` skill now explains how to set up the UI SDK's styles so they don't override your utilities or get blocked by a strict content security policy.
- The `react-components` skill now warns that `shadcn add` can add nothing when nobody can answer its prompt, as in a script or agent shell, and gives a workaround.

## [0.2.0] - 2026-12-25

The React components skill now has your app own its shadcn components, so you can restyle them to match your design.

✨ Added

- Guidance on taking later shadcn updates — overwrite, format and review the diff, so you keep your restyling and choose which upstream changes to accept.
- Component names, props and values now follow your design's, renaming shadcn's where they differ.
- shadcn is set up on the UI SDK base, with its packages pinned to exact versions while it's in beta.
- Guidance on shadcn's `Alert` interrupting screen readers — remove its built-in role and pass it only for messages that appear because something went wrong.

🔧 Changed

- shadcn components are now restyled directly in `components/ui/`, and linted and formatted as your app's own code, while product-specific behaviour stays in wrappers outside it.
- Every themeable value, including control heights, radii and the focus edge, now comes from a theme token, so the look changes in one place.

## [0.1.1] - 2026-12-17

🐛 Fixed
- React tooling's Vite config guidance no longer drops Pint in Laravel apps — it now says to keep a commit-time formatter for another language beside the staged formatter line.

## [0.1.0] - 2026-12-17

Initial release.
