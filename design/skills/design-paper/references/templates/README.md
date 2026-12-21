# Templates: the file furniture as code

Every piece of a file's furniture is built from these files, never drawn from a description, so every file gets identical pieces. They were exported from a working file with `get_jsx`, `get_jsx_component` and `get_tokens`.

| File | What it is | Written with |
|---|---|---|
| `tokens.md` | The furniture's own tokens | `create_tokens` |
| `rules.md` | The three band rules on a page | `create_artboard`, then `update_styles` |
| `call.md` | Call, the square on a proposal card | `write_jsx_component` |
| `pick.md` | Pick, the square on a choice card | `write_jsx_component` |
| `verdict.md` | Verdict, the square on an idea card | `write_jsx_component` |
| `own-pieces.md` | `The file's own pieces`, Furniture's first board, showing Call, Pick and Verdict | `write_jsx` |
| `proposal.md` | Proposal: the component, its board on Furniture, and a card | `write_jsx_component`, then `write_jsx` |
| `choice.md` | Choice: the component, its board on Furniture, and a card | `write_jsx_component`, then `write_jsx` |
| `idea.md` | Idea: the component, its board on Furniture, the Ideas page's first board, and a card | `write_jsx_component`, then `write_jsx` |
| `theme.md` | Theme: the component, its board on Furniture, and a card | `write_jsx_component`, then `write_jsx` |
| `notes-entry.md` | NotesEntry: the component, and an entry | `write_jsx_component`, then `write_jsx` |
| `notes-board.md` | NotesBoard: the component, its board on Furniture, and a page's notes board | `write_jsx_component`, then `write_jsx` |

## Filling them in

- **Placeholders** are `{{LIKE_THIS}}`. Replace every one before writing: one left in place fails the write, since JSX reads it as code.
- **Numbers** (`{{LEFT}}`, `{{TOP}}`, `{{CARD_WIDTH}}`, `{{BOARD_WIDTH}}`, `{{BOARD_n_WIDTH}}`, `{{THEME_WIDTH}}`, `{{PAGE_WIDTH}}`) are bare pixels, no unit.
- **Text** goes in plain. In a prop's quotes it can't hold a straight double quote, so use curly quotes. Between tags, write a brace or an angle bracket as a string expression, `{'{'}`, or the JSX breaks.
- **Component ids** (`{{CALL_ID}}`, `{{PICK_ID}}`, `{{VERDICT_ID}}`, `{{PROPOSAL_ID}}`, `{{CHOICE_ID}}`, `{{IDEA_ID}}`, `{{THEME_ID}}`, `{{NOTES_ENTRY_ID}}`, `{{NOTES_BOARD_ID}}`) are the file's own: `write_jsx_component` returns each as `createdComponents[0].id`, and `get_basic_info` lists them by name.
- **A note with nothing to say is left out,** label and all: each note is a group named for its label, holding the `Label` and its `Line`, and the whole group goes from the `notes` list. A card with no notes leaves `notes` out, and its row and hairline go with it.
- **Keep the styles as they are.** A card that needs a different look is a change to its component, made in its template first.

## Writing one

- **A component** is written with `write_jsx_component` and no `componentId`, once per file (`known-issues.md`), in this order: Call, Pick, Verdict, Proposal, Choice, Idea, Theme, NotesEntry, NotesBoard. NotesBoard imports NotesEntry, so NotesEntry comes first. To change one later, change its template first, then edit the code `get_jsx_component` returns, keeping its `$id`s.
- **A top-level piece** (a board on Furniture or Ideas, a card, a notes board) is written with `write_jsx` into the page's root, its `rootNodeId`, and becomes an artboard labelled by its `layer-name` and placed by its `left` and `top`. A card or a notes board is an artboard holding one instance of its component, and the artboard fits the instance. A card with a call holds its square too, beside the instance.
- **A rule** has no children, so it's made with `create_artboard`, then placed with `update_styles` (`known-issues.md`). `rules.md` holds both calls.
- **A piece added to a placed instance** (a third head, a note, a further entry) is written with `write_jsx`, `targetNodeId` set to the instance, `slot` to the slot's name (`heads`, `notes` or `children`), and `mode: "insert-children"`.

## Each piece

### `tokens.md`

Pass the array to `create_tokens` as it is, before anything else is written: every template uses these tokens, and none of the product's. `--color-paper-page` is bound to each page's background by the person; the rest are used by the templates alone. A file set up before a token joined the array gets that one with `create_tokens` before a template using it is written.

### `rules.md`

Three per banded page, `Scratch`, `Proposed` and `Canonical design`, each `create_artboard` with the page's `pageId`, then its position with `update_styles`. `{{PAGE_WIDTH}}` runs from x 0 to the right edge of the page's widest content in any band: boards and cards alike. It's 1440 on a new page, and each page's rules are as wide as that page needs, widened as it grows. The positions given are an empty page's; SKILL.md's band spacing places them once there's content.

### `call.md`, `pick.md` and `verdict.md`

Write each with `write_jsx_component`, then keep the three ids. Each card with a call has one instance, named `Your call`, written by the card's block as the card artboard's own child, beside its component's instance, absolute, 64px from the artboard's top and right. It never goes in a slot of the instance, which the person can't click into (`known-issues.md`). On a Furniture board, a demo's square sits beside its instance in the demo's wrapper, `top: 96` to clear the wrapper's label, 64px in from the instance's right edge. The only others are Furniture's demos, named `Call`, `Pick` and `Verdict`, which reading the calls skips: only an instance named `Your call` is a call.

### `own-pieces.md`

`The file's own pieces`, the Furniture page's first board, at `left: 0`, `top: 0`: what the page holds, and Call, Pick and Verdict in each of their states, on the card ground they sit on. Its demo instances are named `Call`, `Pick` and `Verdict`, never `Your call`, so reading the calls skips them.

### `proposal.md`

- **The component** is 1440 wide by default. Its board on Furniture goes at `left: 1600`, `top: 0`, its demos' squares named `Call`.
- **A card** is one per proposal, in the Proposed band. cards.md says where it goes and how its boards sit under it.
- `{{SHORT_NAME}}` makes the artboard's label, `Proposal · <short name>`: a few words, under the 50-character cap. `{{KICKER}}` is `Proposal`, or `Proposal · 1 of 3` under a theme.
- `{{YES_LEAD}}` is the bold opening of the yes line: `A yes`, or for a design in states `One design, two states. A yes takes both,`. `{{YES_MEANS}}` finishes it: what taking it does and which canonical board it replaces. Every card keeps its Call or Pick. Where a card's design is used on another page, the yes line names the card that calls its use there.
- The notes are Decided, what's decided; Shows, what the boards show; Same, what stays as it is; Lean, Claude's lean. Each is 560 wide; one that runs past three lines is 1184, two columns.
- `{{CARD_WIDTH}}` is its boards' widths plus 160 for each gap between them: one 1440 board makes 1440, two make 3040, a 1000 email makes 1000. It sets the instance's width.
- **Heads** are for two boards or more, one per board, in board order, each `{{BOARD_n_WIDTH}}` its board's width. `{{STATE_n_LINE}}` is `State 1 of 2 · as a PDF`, or `Step 1 of 2 · …` for a design shown in steps; `{{STATE_n_SHORT}}` names the layer, `Head · as a PDF`. A third board's head is the second's block again, with its own `key`. A one-board card leaves `heads` out.

### `choice.md`

- **The component** is 3040 wide by default, and its kicker is fixed: `Choice · pick one`. Its board on Furniture goes at `left: 4928`, `top: 0`, its demo's square named `Pick`.
- **A card** is one per choice, in the Proposed band. Its ground is a proposal's. What tells it apart is the ink kicker, the big letters and the Pick.
- `{{PICK_LEAD}}` is `Pick A or B.`, `Pick A, B or C.` with a third option, or `Pick A, B, C or D.` with a fourth. `{{PICK_MEANS}}` follows it: what the pick replaces and where the other option goes.
- The notes are Decided, Then (what follows the pick) and Lean, sized as a proposal's. What each option is goes in its head, not in a note.
- `{{OPTION_A_NAME}}` and `{{OPTION_B_NAME}}` name each option in two or three words, `{{WHAT_A_IS}}` and `{{WHAT_B_IS}}` say what it is in a line.
- `{{BOARD_WIDTH}}` sizes both heads, each as wide as its board. `{{CARD_WIDTH}}` is the proposal card's sum.
- The `Lean` pill sits in the name row of the option Claude leans to. With no lean, delete it.
- A third or fourth option is Head · B again, with the letter C or D and its own `key`.

### `idea.md`

- **The component** is 1440 wide by default, and its kicker is fixed: `Idea`. Its board on Furniture goes at `left: 13184`, `top: 0`, its demos' squares named `Verdict`.
- **The Ideas page's first board,** `Feature ideas`, says what the page holds, at `left: 0`, `top: 0` on Ideas.
- **A card** is one per idea, on the Ideas page. Any drawings already made for the idea are parked 200px below it, at true size, 160px apart.
- `{{SHORT_NAME}}` makes the artboard's label, `Idea · <short name>`, under the cap. `{{TITLE}}` names the feature and can say more.
- `{{WHAT}}` says what the feature is, in a line or two. `{{WHY}}` says why it would be worth having. `{{TOUCHES}}` names the pages it would touch, by name: `3 · Editor, 7 · Settings`.
- `{{QUESTION}}` is the id of its open question in the project's record. With none, leave the `question` prop out, and its note goes.
- `notes` holds any other note, after Why, Touches and Question: `{{NOTE_LABEL}}` over `{{NOTE_LINE}}`, its `{{NOTE_KEY}}` the label in lower case. A further note is the group again with its own `key`; a card with no other note leaves `notes` out.

### `theme.md`

- **The component** is 4960 wide by default; its ink band runs 64px in from each side at any width. Its board on Furniture goes at `left: 8256`, `top: 0`.
- **A card** is one per subject that has several decisions, in the Proposed band, above its decisions' cards. It carries no call: each decision under it has its own card and call.
- `{{SUBJECT_SHORT}}` makes the label `Theme · <subject>`, under the cap; `{{SUBJECT}}` is the title and can say more. `{{ABOUT}}` says what it's about.
- `{{COUNT}}` is the number of decisions under it; `{{DECISIONS}}` is `proposals`, or `decisions` when a choice is among them. `{{COUNT_WORD}}` is the count in words, for "Look at the four proposals below,"; `{{LOOK_AT}}` lists them, left to right.
- The notes are Decided, Open, Lean and Elsewhere (what of the subject sits on other pages), 560 wide each.
- `{{THEME_WIDTH}}` is the row of its decisions: each decision's card width, plus 480 between each two.

### `notes-entry.md` and `notes-board.md`

- **NotesEntry** comes before NotesBoard, which imports it. NotesBoard's board on Furniture shows both, at `left: 11584`, `top: 0`.
- **A page's notes board** is one per page with comments acted on and not yet resolved, left of the page's first canonical board: `left: -640`, `top: 0`, so a 160px gap separates its 480px from the board at x 0. `{{PAGE_NAME}}` and `{{DATE}}` make its kicker (`3 · Editor · 17 Dec`).
- **Each entry** is one comment. `{{SUBJECT}}` names it, `Entry · <subject>`, and is its `key`. `{{THEIR_WORDS}}` are the person's words in short, `{{WHAT_CHANGED}}` opens `In place.` for a change made below the rule or `Proposed.` for one waiting in Proposed, and `{{LOOK_AT}}` is the board to look at, named as SKILL.md says. The first entry is written with the board; each further one is `notes-entry.md`'s entry block, into the board's NotesBoard instance.
