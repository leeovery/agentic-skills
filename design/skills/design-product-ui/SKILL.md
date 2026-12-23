---
name: design-product-ui
description: Designing the signed-in screens of a product, such as dashboards, lists, editors, settings, forms, dialogs and empty states, and writing the words on them. Use when designing, restyling or reviewing a product's own screens, or writing their labels, buttons, errors, confirmations and help. Not for public pages that sell the product (design-marketing-pages).
---

# Product UI

A product's own screens are used every day by people who came to get something done. They favour density, scanning and speed over impression. Nothing here sells: the person has already bought it.

## Before drawing

- **What did they come to do?** Name the one or two tasks the screen is for, and how often each is done. The common one is quickest, and the rare one is findable.
- **What do they need to know to do it?** That takes the space. Everything else gives way.
- **What can go wrong?** Nothing there yet, too much, someone else editing, no permission, a failure halfway.

## Rules

- **Data first.** The content the person came for takes the space; chrome, headings and decoration give way to it.
- **Dense and scannable.** Rows and columns aligned so the eye runs down them; numbers right-aligned in tables, with their units consistent.
- **One primary action per view.** Other actions are secondary or tucked away, so the next step is never in doubt.
- **A keyboard path through every task,** with focus visible at each step.
- **Tables are for comparing rows.** Sorting, the columns that matter first, and nothing a row repeats from its neighbours.
- **A card holds a number and a short label only when it's a stat tile.** A content card holds its content; a sentence in a stat tile is a sign it should be something else.
- **Empty, loading and error are designed screens,** each saying what happened and what to do next, never a blank space or a spinner alone.
- **A control looks like what it is.** A field at rest never looks disabled, and a list of choices never looks like a list of steps.

## Words

Interface words help someone use the product. They explain a technical thing in simple language, then get out of the way. Read [references/words.md](references/words.md) when writing any of them.

## Related

- [design-principles](../design-principles/SKILL.md): the rules true of every design
- [design-paper](../design-paper/SKILL.md): keeping the design in a Paper file
- [design-copywriting](../design-copywriting/SKILL.md): words that sell, which is a different job
