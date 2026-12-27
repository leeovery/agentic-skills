---
name: design-principles
description: The few design rules an agent drifts from by default, true of every screen and page drawn in pixels, web and app, public page or signed-in screen; tokens only, one icon set, a small type ramp, real and worst-case content, every state drawn, no layout shift, a component reused before a variant, one set of names for common components, and copy without AI tells. Use when designing or restyling a screen, a component or a page, naming a component, its variants or a token, or reviewing one before sign-off.
---

# Design Principles

These are not design principles in general: an agent knows those. They are the few rules it drifts from by default, the ones that keep a design on task. The numbers (sizes, colours, spacing) belong to each project, set once as its tokens; these rules hold whatever the numbers are.

## Rules

- **Every value comes from the project's tokens.** Colour, size, spacing, radius and shadow are each one of the project's named values, never a raw one, so the design stays one system and a change to a token changes every use of it.
- **One icon set, at one stroke weight.** Mixed sets and weights read as assembled rather than designed.
- **A small type ramp, with hierarchy from colour and size before weight.** Few sizes, and weights capped at the few the ramp names, because every extra size or weight is one more level a reader has to rank.
- **Design with real content and real data, never placeholder text.** Sample names are ordinary, common names. Placeholder text hides how long things really are and what the screen is for.
- **Break it with the worst content before sign-off:** the longest name, nothing, one item, thousands, an error, a slow load. A design that only works with tidy content doesn't work.
- **No layout shift, and motion only where it explains a change,** such as where something came from or went. Motion for its own sake is noise, and a shifting layout loses the reader's place.
- **Settle every foundation before a component is drawn from it, and all of them before anything is built.** List the ones the product needs: colour by role, type, spacing, corners, lines, shadows, icons, motion, the states of each kind of control, what sits above what, the widths of dialogs and menus, how the layout behaves on a narrower window, and whatever else the product turns out to need. Decide each one and write it down, or write down that it doesn't apply. One left open is decided by whoever draws first, then differently by whoever draws next, and that's how a product drifts. It's cheap to settle at the start, and costs every screen and every line of code resting on it later.
- **Settle the whole palette by role before a screen has any of it.** The main colour has to carry words, sit beside the greys and be told from every other role. Yellow and amber usually fail: white can't be read on them, and large areas turn brown on dark grey, so they do better as small marks with dark words. Measure every word and mark on every ground it can sit on, in each theme the product has, and check that roles seen side by side can be told apart by someone colour-blind.
- **One set of states for each kind of control.** Rest, hover, pressed, focus, selected, open, disabled, and selected with focus are settled once for each kind (filled, quiet, a field, a row), in each theme the product has, and every control of that kind takes them from there. One row coloured on hover where another goes grey is the first thing a person notices. Some looks hold across every kind: focus is one look, readable on every ground it can land on; what's chosen never looks the same as what's pointed at; a control whose menu is open looks pressed; and disabled is one look. Where two states look the same, the design says so.
- **Draw every interactive state:** those, with pending and invalid, and loading where content has to arrive, so none is left for code to invent.
- **A hover state draws the pointer where it hovers,** so it reads as a hover.
- **Reuse a component before making a variant,** and a variant before a new component, because each new one is another thing to keep consistent.
- **A common component has one name,** always the same in the design and the code, and the same across projects unless one has a good reason to differ, so that work on one carries over to the next. Its variants, sizes, states and tokens do too. [references/names.md](references/names.md) holds the names to start from: read it before naming any of them.
- **Write copy from the user's side, for someone seeing the product for the first time:** what a thing is for them and why it matters, in their words and whole plain sentences, never the product's internal terms or compressed fragments. No AI tells: no em dashes, no lists of three for rhythm, no "It's about…" or "not just X, but Y". Say what the thing does.

## What's being designed

These rules hold for both, but the two jobs are different, so read the skill for the one in hand:

- **A public page that sells the product,** such as a homepage, features or pricing page: [design-marketing-pages](../design-marketing-pages/SKILL.md), with [design-copywriting](../design-copywriting/SKILL.md) for its words. It's read once, by someone deciding whether to care.
- **A signed-in screen,** such as a dashboard, list, editor or settings page: [design-product-ui](../design-product-ui/SKILL.md), its words included. It's used every day, by someone with something to get done.

Sign-up and sign-in sit between them. The visitor has decided, so they follow design-product-ui, in the look of the public site.

A terminal UI, a CLI's output or a TUI, is designed in cells, not pixels: [design-terminal](../design-terminal/SKILL.md), not these rules.

## Related

- [design-paper](../design-paper/SKILL.md): how a design is kept in a Paper file and handed to code
- [design-terminal](../design-terminal/SKILL.md): a terminal UI, designed in cells under the terminal's limits
