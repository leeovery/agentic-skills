# Templates: the file furniture as code

Every piece of a file's furniture is built from these files, never drawn from a description, so every file gets identical pieces. They were exported from a working file with `get_jsx`, `get_jsx_component` and `get_tokens`, then written back once each to check they render the same.

| File | What it is | Written with |
|---|---|---|
| `tokens.md` | The furniture's own tokens | `create_tokens` |
| `call.md` | Call, the square on a proposal card | `write_jsx_component` |
| `pick.md` | Pick, the square on a choice card | `write_jsx_component` |
| `call-board.md` | `C.00 · Your call`, the Components page's board showing Call and Pick | `write_jsx` |
| `rules.md` | The three band rules on a page | `create_artboard`, then `update_styles` |
| `proposal-card.md` | A proposal card: header, its Call, notes and a head per board | `write_jsx` |
| `choice-card.md` | A choice card: header, its Pick, notes and a head per option | `write_jsx` |
| `theme-card.md` | A theme's header card, over the cards of its decisions | `write_jsx` |
| `notes-board.md` | A page's notes board with its first entry | `write_jsx` |
| `notes-entry.md` | Each further entry on a notes board | `write_jsx`, into its Entries |

## Filling them in

- **Placeholders** are `{{LIKE_THIS}}`. Replace every one before writing: one left in place fails the write, since JSX reads it as code.
- **Numbers** (`{{LEFT}}`, `{{TOP}}`, `{{CARD_WIDTH}}`, `{{BOARD_WIDTH}}`, `{{THEME_WIDTH}}`, `{{RULE_WIDTH}}`) are bare pixels, no unit.
- **Text** goes in plain. Write a brace or an angle bracket as a string expression, `{'{'}`, or the JSX breaks.
- **Component ids** (`{{CALL_ID}}`, `{{PICK_ID}}`) are the file's own: `write_jsx_component` returns them as `createdComponents[0].id`, and `get_basic_info` lists them by name, Call and Pick.
- **A note with nothing to say is deleted,** label and all: each note is a group named for its label, holding the `Label` and its `Line`, and the whole group goes, never left empty.
- **Keep the styles as they are.** A card that needs a different look is a change to the template, made here first.

## Writing one

- **A top-level piece** (a card, a notes board, the call board) is written with `write_jsx` into the page's root, its `rootNodeId`, and becomes an artboard labelled by its `layer-name` and placed by its `left` and `top`.
- **A rule** has no children, so it's made with `create_artboard`, then placed with `update_styles` (`known-issues.md`). `rules.md` holds both calls.
- **A piece inside another** (a third head on a card, an entry on a notes board) is written with `targetNodeId` set to its parent.
- **Write a component once per file** (`known-issues.md`). To change one later, edit the code `get_jsx_component` returns, keeping its `$id`s.

## Each piece

### `tokens.md`

Pass the array to `create_tokens` as it is, before anything else is written: every template uses these tokens, and none of the product's. `--color-paper-page` is bound to each page's background by the person; the rest are used by the templates alone. A file set up before a token joined the array gets that one with `create_tokens` before a template using it is written.

### `call.md` and `pick.md`

Write each with `write_jsx_component` and no `componentId`, then keep the two ids. Each card with a call of its own gets one instance, named `Your call`, from its template. The only others are the call board's demos, named `Call` and `Pick`, which reading the calls skips: only an instance named `Your call` is a call.

### `call-board.md`

`C.00 · Your call`, the Components page's board for the two components: their states, on the card ground they sit on. It is the first board below that page's Canonical design rule, `left: 0`, `top: 0`, numbered 00 so the product's components start at `C.01`. Its demo instances are named `Call` and `Pick`, never `Your call`, so reading the calls skips them.

### `rules.md`

Three per banded page, `Scratch`, `Proposed` and `Canonical design`, each `create_artboard` with the page's `pageId`, then its position with `update_styles`. `{{PAGE_WIDTH}}` runs from x 0 to the right edge of the page's widest content in any band: boards and cards alike. It's 1440 on a new page, and each page's rules are as wide as that page needs, widened as it grows. The positions given are an empty page's; SKILL.md's band spacing places them once there's content.

### `proposal-card.md`

One per proposal, in the Proposed band. cards.md says where it goes and how its boards sit under it.

- `{{SHORT_NAME}}` makes the artboard's label, `Proposal · <short name>`: a few words, under the 50-character cap.
- `{{YES_LEAD}}` is the bold opening of the yes line: `A yes`, or for a design in states `One design, two states. A yes takes both,`. `{{YES_MEANS}}` finishes it: what taking it does and which canonical board it replaces. Every card keeps its Call or Pick. Where a card's design is used on another page, the yes line names the card that calls its use there.
- The notes are Decided, what's decided; Shows, what the boards show; Same, what stays as it is; Lean, Claude's lean. Each is 560 wide; one that runs past three lines is 1184, two columns. Delete any with nothing to say, its label with it. A card with no notes at all deletes the whole Notes row.
- `{{CARD_WIDTH}}` is its boards' widths plus 160 for each gap between them: one 1440 board makes 1440, two make 3040, a 1000 email makes 1000.
- **Heads** are for two boards or more, one per board, in board order, each `{{BOARD_n_WIDTH}}` its board's width. `{{STATE_n_LINE}}` is `State 1 of 2 · as a PDF`, or `Step 1 of 2 · …` for a design shown in steps; `{{STATE_n_SHORT}}` names the layer, `Head · as a PDF`. A third board's head is the second's block again. A one-board card deletes the Heads row.

### `choice-card.md`

One per choice, in the Proposed band.

- Its ground is a proposal's. What tells it apart is the ink kicker, the big letters and the Pick.
- `{{PICK_MEANS}}` follows the bold "Pick A or B.": what the pick replaces and where the other option goes.
- The notes are Decided, Then (what follows the pick) and Lean, sized as a proposal's. What each option is goes in its head, not in a note.
- `{{OPTION_A_NAME}}` and `{{OPTION_B_NAME}}` name each option in two or three words, `{{WHAT_A_IS}}` and `{{WHAT_B_IS}}` say what it is in a line.
- `{{BOARD_WIDTH}}` sizes both heads, each as wide as its board. `{{CARD_WIDTH}}` is the proposal card's sum.
- The `Lean` pill sits in the name row of the option Claude leans to. With no lean, delete it.
- A third option is Head · B again, with the letter C, and the line opens "Pick A, B or C."

### `theme-card.md`

One per subject that has several decisions, in the Proposed band, above its decisions' cards. It carries no Call: each decision under it has its own card and call.

- `{{SUBJECT_SHORT}}` makes the label `Theme · <subject>`, under the cap; `{{SUBJECT}}` is the title and can say more.
- `{{COUNT}}` is the number of decisions under it; `{{DECISIONS}}` is `proposals`, or `decisions` when a choice is among them. `{{COUNT_WORD}}` is the count in words, for "Look at the four proposals below,"; `{{LOOK_AT}}` lists them, left to right.
- The notes are Decided, Open, Lean and Elsewhere (what of the subject sits on other pages), 560 wide each. Delete a group with nothing to say, label and all.
- `{{THEME_WIDTH}}` is the row of its decisions: each decision's card width, plus 480 between each two. `{{RULE_WIDTH}}` is `{{THEME_WIDTH}}` less 128.

### `notes-board.md` and `notes-entry.md`

One notes board per page with comments acted on and not yet resolved, left of the page's first canonical board: `left: -640`, `top: 0`, so a 160px gap separates its 480px from the board at x 0. `{{PAGE_NAME}}` and `{{DATE}}` head it (`3 · Editor · 17 Dec`). Each entry is one comment: `{{THEIR_WORDS}}` in short, `{{WHAT_CHANGED}}` opening `In place.` for a change made below the rule or `Proposed.` for one waiting in Proposed, and `{{LOOK_AT}}`, the board to look at, named as SKILL.md says. Further entries are `notes-entry.md`, written into the board's `Entries` frame.
