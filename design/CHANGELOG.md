# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.7.1] - 2026-12-30

🔧 Changed

- The "Your call" square is now yours alone — Claude no longer sets or resets it, even to match a call you give in chat or a comment.
- A call found only in a square's setting is now confirmed with you before any boards move, and an open design comment on the card or its boards holds it back.
- Sending a design back now gets you new boards on a fresh card, with the earlier versions kept so you can compare or go back to them.
- Ideas you defer are now marked "· later" in their names, so they stay out of the waiting count even when you give the call outside the square.

🐛 Fixed

- Boards that Paper places somewhere other than intended are now caught by checking the position of everything written or moved.
- Checks of pages with more than 100 artboards no longer stop at the first 100.

## [0.7.0] - 2026-12-29

💥 Breaking

- The `design-paper` skill now numbers boards as page, board and version, so in a file numbered the old way, `3.28.2` now reads as the second version of board 28 rather than the second board of subject 28.

🔧 Changed

- A board moved to another page now gets a new number instead of keeping its old one, which is noted in the project's record and never reused.
- The list of what's built now names boards by page and board alone, such as `3.28`, so a redesign doesn't leave it out of date.

## [0.6.0] - 2026-12-29

Board numbers in design-paper now stay put, and a finished design can be handed over to be built.

✨ Added
- A whole-design check before building — agents that didn't draw it open every board to find gaps, contradictions and undecided details.
- One list of what will be built, kept in your project — each feature in plain words with its board numbers, for you to read and trim before planning.
- Every agreed board saved as a picture in your project — building and reviewing a screen can check its look without Paper.

🔧 Changed
- Board numbers are now permanent and written as page.subject.board, such as `3.28.2`, with replaced versions archived and existing files renumbered only if you agree.
- Built screens are held to their boards, and better ideas found while building are proposed to you before anything is built from them.

## [0.5.0] - 2026-12-29

Looks are now settled from the foundations up, with one palette and one set of states, so screens stay consistent.

🔧 Changed

- Every foundation the product needs is now settled before components are drawn from it, and nothing is built until all of them are decided.
- Changes to colour, states, corners, sizes or shadows now start at Foundations rather than on individual screens, though a rough trial screen may come first to find a direction.
- Each kind of control gets one shared set of states, shown in Foundations, so hover, focus, selected and disabled behave consistently across the product.
- The whole palette is settled by role before any screen uses it, with checks for readability in each theme and for colour-blind users.
- A foundation found missing mid-design is gathered from what components already do and proposed to you as one consistent set, not a list of options.
- Before a new look is proposed, a design file that has fallen behind the built product is brought up to date.
- Screens are built from component instances rather than hand-drawn copies with their own values.
- Paper design work now accounts for two more quirks, with scaled previews (including on iPad) and icons disappearing when a component is rewritten.

## [0.4.1] - 2026-12-26

Takes out everything v0.4.0 added to the marketing and copywriting skills. All the design skills read as they did in v0.3.0.

## [0.4.0] - 2026-12-26

Marketing pages are now planned from research, so ideas for a page argue for the product in different ways instead of only varying the layout.

✨ Added
- Research before planning a marketing page — covers who it's for, what else they could use and how others sold the same kind of thing.
- Guidance for trying several directions — each makes its own case, is drawn as a whole page, and your reactions shape the next round.

🔧 Changed
- Asking for a few quick ideas no longer skips straight to layouts — the case for the product is worked out in text first.
- The marketing pages skill now also applies when you're researching a page or sketching ideas for one.
- Page design and review now push for something that reads as a website, uses one believable sample customer and sells the product's main value on the first screen.
- Claims about what only your product does are now checked against the market, including free tools and big companies.
- If you'd rather react to a finished page than approve its words first, the copy is still written as text but drawn without waiting for your yes.

## [0.3.0] - 2026-12-25

✨ Added

- `design-principles` gives common components, and their variants, sizes, states and tokens, one set of names to start from in design and code — projects can change one for good reason, and the skill now applies when naming them too.

🔧 Changed

- `design-principles` now asks for pending and invalid states to be drawn in place of a general error state, and loading only where content has to arrive.

## [0.2.1] - 2026-12-24

🐛 Fixed

- The terminal design demo's sample git user now has an `example.com` email address, a domain reserved for examples.

## [0.2.0] - 2026-12-24

✨ Added

    - New `design-terminal` skill for designing CLI and TUI interfaces, from picking a look to testing the build against it and recording demos — `design-principles` now covers pixel-drawn screens and points terminal work here.

## [0.1.0] - 2026-12-23

Initial release.
