# Setting up a new file

The exact steps from nothing to a file ready for its first design, and what that design is. Every piece is written from `references/templates/`; the template notes in `templates/README.md` say how to fill each in.

## 1. Decide the product pages

Which product pages a file has is a judgement, made from the project's spec, or the talk behind one:

- **One page per main area a person goes to:** a place in the product with its own screens, such as sign-in, the main list, the editor, settings.
- **In the order a person meets them** on first use, numbered from 1. A page added later goes where it belongs in the list and takes the next number, since a page keeps its own for good (SKILL.md, Numbering).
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
   - `Ideas`, no icon;
   - `Flow and architecture`, icon `blueprint`;
   - `Archive`, icon `paper`;
   - `Furniture`, no icon.
4. `arrange_pages` with the whole order, `{ "type": "divider" }` where each divider goes:

   ```
   Foundations, Components, Brand,
   divider,
   1 · <Area>, 2 · <Area>, …,
   divider,
   Ideas, Flow and architecture, Archive,
   divider,
   Furniture
   ```

What each page holds is in SKILL.md, under "Starting a file". A product page's icon changes only when something waits on the person.

## 3. The tokens

`create_tokens` with the array in `templates/tokens.md`, as it is. These are the furniture's own, so they hold whatever the product's design system turns out to be; the product's tokens come later, from the Foundations work, and the furniture never uses them.

## 4. The Furniture and Ideas pages

The file's own pieces come before any card, since every card is an instance of one.

1. `write_jsx_component` with each component block, no `componentId`, in this order, keeping each id from `createdComponents[0].id` for the blocks that import it:
   - `templates/call.md`, then `templates/pick.md`, then `templates/verdict.md`;
   - `templates/proposal.md`, then `templates/choice.md`, then `templates/idea.md`;
   - `templates/theme.md`;
   - `templates/notes-entry.md`, then `templates/notes-board.md`, NotesEntry's id filled in.
2. On the Furniture page, `write_jsx` with each board, its ids filled in, into that page's root, `top: 0`, 160px apart:

   | Board | From | left |
   |---|---|---|
   | The file's own pieces | `templates/own-pieces.md` | 0 |
   | Proposal card | `templates/proposal.md` | 1600 |
   | Choice card | `templates/choice.md` | 4928 |
   | Theme card | `templates/theme.md` | 8256 |
   | Notes board | `templates/notes-board.md` | 11584 |
   | Idea card | `templates/idea.md` | 13184 |

3. On the Ideas page, `write_jsx` with `templates/idea.md`'s first board, `Feature ideas`, into that page's root, at `left: 0`, `top: 0`.

Write each component once (`known-issues.md`).

## 5. The rules

Every banded page gets the three rules: the three system pages and every product page. Ideas, Flow and architecture, Archive and Furniture have none.

For each such page, the three `create_artboard` calls in `templates/rules.md` with that page's `pageId`, then `update_styles` on each to its place (`known-issues.md`). On an empty page, 1440 wide:

| Rule | left | top |
|---|---|---|
| Scratch | 0 | -744 |
| Proposed | 0 | -496 |
| Canonical design | 0 | -248 |

Each rule is 8px tall and sits 240px above the next, and the Canonical design rule's foot is 240px above the first canonical board at y 0. Paper draws each rule's name as its label.

## 6. Page backgrounds

The MCP can't set a page's background (`known-issues.md`), so the pages keep Paper's own grey until the person binds each to `--color-paper-page` themselves. Mention it once, at the end of setup; don't ask for it or chase it. It's theirs to do when they want it.

## 7. Check it

- `get_basic_info` with each `pageId`: three rules on each banded page, named, at their places; the six boards on Furniture and the one on Ideas; the nine components by name.
- `get_screenshot` of each board on Furniture: each component in the states its template draws, the three squares on `The file's own pieces`; and of the board on Ideas.
- Read the page list back: three system pages, a divider, the product pages, a divider, Ideas, Flow and architecture, Archive, a divider, Furniture.

## 8. The first proposal: the foundations

A new file's first proposal is its foundations, in the Foundations page's Proposed band: one proposal card, placed from `templates/proposal.md`, over a board each for colour by role, type, spacing, radius, borders and lines, elevation, icons and motion, in one row 160px apart, a head per board (`1 of 8 · Colour`). One yes takes them all, and they go below the rule as `F.1.1` to `F.8.1`. Where the product already has values named for its own things, a ninth board, `Product tokens`, follows the eight in the same card.

The proposal sets the product's tokens: it creates the tokens it proposes with `create_tokens`, so its boards are drawn on them, and a redraw changes them with `set_tokens`.

Paper's guide asks for a design brief before a new design. That brief belongs to this first proposal alone; every later design works from the tokens it sets.

Until the person signs the foundations off, raw values are fine in Scratch only.
