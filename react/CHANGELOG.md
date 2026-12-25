# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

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
