# Setting up a new file

The exact steps from nothing to a file ready for its first design, and what that design is. Every piece is written from `references/templates/`; the template notes in `templates/README.md` say how to fill each in.

## 1. Decide the product pages

Which product pages a file has is a judgement, made from the project's spec, or the talk behind one:

- **One page per main area a person goes to:** a place in the product with its own screens, such as sign-in, the main list, the editor, settings.
- **In the order a person meets them** on first use, numbered from 1.
- **Areas that share their screens share a page;** an area grows its own page only once it has screens of its own.
- **What spans the whole product** (a command palette, toasts, shortcuts) gets one page, `Across the app`, after the areas; the product's edges (first run, not found, errors) get another, `Edges`, last.
- **Names are what the person calls the area,** short: `1 · Sign-in and onboarding`, `2 · Templates`.

Put the list to the person in one line and take their yes before creating pages: it is the file's structure, and every later board is numbered from it. A list the person has already given is their yes.

## 2. Create the file and its pages

1. `create_file` with the project's name, then `open_file` with the id it returns.
2. Rename the page the file starts with to `Foundations`, icon `swatches`, with `update_pages`, rather than leave an empty page behind (`known-issues.md`).
3. `create_page` for each of the rest, giving `name` and `icon`:
   - `Components` and `Brand`, icon `swatches`;
   - each product page, `1 · <Area>` and on, no icon;
   - `Flow and architecture`, icon `blueprint`;
   - `Archive`, icon `paper`.
4. `arrange_pages` with the whole order, `{ "type": "divider" }` where each divider goes:

   ```
   Foundations, Components, Brand,
   divider,
   1 · <Area>, 2 · <Area>, …,
   divider,
   Flow and architecture, Archive
   ```

What each system page holds is in SKILL.md, under "Starting a file". A product page's icon changes only when something waits on the person.

## 3. The tokens

`create_tokens` with the array in `templates/tokens.md`, as it is. These are the furniture's own, so they hold whatever the product's design system turns out to be; the product's tokens come later, from the Foundations work, and the furniture never uses them.

## 4. The components

1. `write_jsx_component` with `templates/call.md`, no `componentId`. Keep the id from `createdComponents[0].id`.
2. The same with `templates/pick.md`.
3. On the Components page, `write_jsx` with `templates/call-board.md`, its two ids filled in, at `left: 0`, `top: 0`, into that page's root. It is `C.00 · Your call`.

Write each component once (`known-issues.md`).

## 5. The rules

Every banded page gets the three rules: the three system pages and every product page. Flow and architecture and Archive have none.

For each such page, the three `create_artboard` calls in `templates/rules.md` with that page's `pageId`, then `update_styles` on each to its place (`known-issues.md`). On an empty page, 1440 wide:

| Rule | left | top |
|---|---|---|
| Scratch | 0 | -744 |
| Proposed | 0 | -496 |
| Canonical design | 0 | -248 |

Each rule is 8px tall and sits 240px above the next, and the Canonical design rule's foot is 240px above the first canonical board at y 0. Paper draws each rule's name as its label.

The Components page's Canonical design band starts with the call board, `C.00 · Your call`, at y 0 below its rule.

## 6. The person binds the page backgrounds

Binding a page's background is the person's one step (`known-issues.md`). Ask them, in the chat:

```
In each page's settings, set the background to the --color-paper-page token. It's every page: the three system pages, the product pages, Flow and architecture, and Archive.
```

Until they have, white boards sit on Paper's own grey.

## 7. Check it

- `get_basic_info` with each `pageId`: three rules on each banded page, named, at their places; the call board on Components.
- `get_screenshot` of the call board: the Call and Pick states as `templates/call-board.md` draws them.
- Read the page list back: three system pages, a divider, the product pages, a divider, Flow and architecture, Archive.

## 8. The first proposal: the foundations

A new file's first proposal is its foundations, in the Foundations page's Proposed band: one proposal card, written from `templates/proposal-card.md`, over a board each for colour by role, type, spacing, radius, borders and lines, elevation, icons and motion, in one row 160px apart, a head per board (`1 of 8 · Colour`). One yes takes them all, and they go below the rule as `F.01` to `F.08`. Where the product already has values named for its own things, a ninth board, `Product tokens`, follows the eight in the same card.

The proposal sets the product's tokens: it creates the tokens it proposes with `create_tokens`, so its boards are drawn on them, and a redraw changes them with `set_tokens`.

Paper's guide asks for a design brief before a new design. That brief belongs to this first proposal alone; every later design works from the tokens it sets.

Until the person signs the foundations off, raw values are fine in Scratch only.
