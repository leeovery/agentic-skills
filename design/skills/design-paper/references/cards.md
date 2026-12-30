# Cards: how to build them

What the Proposed band holds, and how it's laid out. The rules for when and why are in SKILL.md, under "Proposed". Every card is an instance of its component on the Furniture page, placed from its card block in `templates/`, never drawn from a description: the code is the spec, and `templates/README.md` says how to fill each one in. What follows is what the code can't say: sizes that depend on the boards, where things go, and how they move.

## The page around them

- **Page background:** `--color-paper-page`, which the person binds in each page's settings (`known-issues.md`).
- **The furniture's tokens,** from `templates/tokens.md`. File furniture, never used in a design; the furniture never uses the product's tokens. Only `--color-paper-page` and `--color-paper-rule` flip with the canvas; a card's grey and its ink read on both.
- **Band rules:** three per banded page, `Scratch`, `Proposed` and `Canonical design`, from `templates/rules.md`. Paper draws each rule's name above it as its label (`known-issues.md`); the labels say nothing more. A page's rules span its widest content, cards included.

## A decision

A decision is its card and its boards:

```
┌──────────────────────────────────────────────── card ─┐
│ PROPOSAL                                    ┌┄┄┐    │
│ <Title>                                     └┄┄┘    │
│ A yes <what taking it does>…              Your call │
│ ─────────────────────────────────────────────────── │
│ DECIDED        SHOWS          SAME          LEAN     │
│ <note>         <note>         <note>        <note>   │
│ ━━━━━━━━━━━━━━━━━━━━━━       ━━━━━━━━━━━━━━━━━━━━━━ │
│ State 1 of 2 · <what>        State 2 of 2 · <what>   │
└──────────────────────────────────────────────────────┘
                     200px
┌──── board 1, true size ────┐ 160 ┌──── board 2 ─────┐
│                            │     │                   │
└────────────────────────────┘     └───────────────────┘
```

- **The card** is a top-level artboard named for its decision, holding one instance of its component (Proposal, Choice or Theme) and, on a proposal or a choice, its square beside it. The instance's width is its boards' and the 160px gaps between them, and the artboard fits it. Its left edge lines up with its first board's.
- **The boards** are top-level artboards at true size, 200px below the card, 160px apart, with no ring and no wrapper. Each board's head sits at the foot of the card, under a 2px ink line exactly as wide as the board, so the card reads as the board's title block.
- **A one-board card** has no heads: its notes are its last row.
- **The square for the call,** Call or Pick, is the card artboard's own child, beside the instance: absolute at the card's top right, 64px from the artboard's top and right, named "Your call". It never goes in a slot of the instance, where the person couldn't click it (`known-issues.md`). The card is the square's artboard and its parent. Every card has one.

### A proposal card

A Proposal, from `templates/proposal.md`. One design, to take or send back.

- **The kicker** is "Proposal", or `Proposal · 1 of 3` under a theme.
- **The yes line** opens bold, "A yes", and says what taking it does and which canonical board it replaces. For one design on several boards it opens "One design, two states. A yes takes both,".
- **The notes** are a row of 560px columns under a hairline: Decided, Shows, Same, Lean. A note with nothing to say is left out, label and all, and with no notes the row and its hairline go; a long one spans two columns, 1184px.
- **Heads:** `State 1 of 2 · as a PDF` over a line saying what that board shows, or `Step 1 of 2 · …` for a design shown in steps.

### A choice card

A Choice, from `templates/choice.md`. Options of one thing, pick one.

- **The same light ground** as a proposal; the ink kicker, "Choice · pick one", fixed in the component, and the big letters tell it apart. No radio circles: the pick is made on Pick.
- **The pick line** opens bold, "Pick A or B.", and says what the pick replaces.
- **Its notes** are Decided, Then (what follows the pick) and Lean.
- **Each head** is the option's letter, 144px, then its name, Claude's lean as a pill beside the name it leans to, and a line on what the option is.
- **The options' boards** are drawn on the same base screen, so only the difference changes.

### A theme

A Theme, from `templates/theme.md`. Several decisions on one subject.

```
┌━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━┐
│ THEME · 3 PROPOSALS                                                              │
│ <Subject>                                                                        │
│ What it's about; look at the three proposals below…                              │
│ DECIDED     OPEN     LEAN     ELSEWHERE                                          │
└──────────────────────────────────────────────────────────────────────────────────┘
                                      200px
┌─ decision card ─┐  480  ┌─ decision card ─┐  480  ┌─ decision card ─┐
└─────────────────┘       └─────────────────┘       └─────────────────┘
                                      200px
┌─ its boards ────┐       ┌─ its boards ────┐       ┌─ its boards ────┐
```

- **The theme card** is a top-level artboard holding a Theme as wide as the row of its decisions, with a 12px ink band across its top, 64px in from each side, the kicker `Theme · 3 proposals`, the subject as its title, what it's about, "Look at the three proposals below, left to right…", and the notes that have something. It has no Call and counts nothing.
- **Its decisions** sit 200px below it in one row, 480px apart, each its own card with its own Call, every card's top on one line and every board's top on one line. A shorter card is given the tallest one's height, so their feet line up.
- **Across pages:** a theme split across pages has a theme card on each, and each names where the rest is under Elsewhere.

## Names

Top-level artboards carry short names, since a long one runs into its neighbours at low zoom, and every name stays under 50 characters (`known-issues.md`):

- `Proposal · History pictures`;
- `Choice · Publish picture`;
- `Theme · Pictures of templates`.

A proposed board takes the name it will keep, without a number and without "proposal": `Download · PDF document`. An option's board leads with its letter: `A · Alone`. It gets its number when taken.

## Laying out a band

The newest decision goes on top, under the band's rule; the oldest sits lowest, nearest the Canonical design rule.

1. Measure each card and board. On a page the person isn't viewing, screenshot a region far taller than it and read its size from Paper's clipping note (`known-issues.md`).
2. Stack the decisions upward from the Canonical design rule, oldest first. The oldest's lowest board foot sits 240px above that rule's top; its boards sit 200px below its card. The next decision's lowest board foot sits 480px above the card below it, and so on, the newest on top. All at `left: 0`. The canonical rule and everything below it never move.
3. Put the Proposed rule's top 248px above the top card (the rules are 8px tall, so 240px clear).
4. Put the Scratch rule 240px above Scratch's top board, or 248px above the Proposed rule when Scratch is empty.
5. Set the three rules' width, with `update_styles`, to the page's widest content, cards and canonical boards included.

## Making one

1. Write the card with `write_jsx` into the page's root from its template's card block, with every placeholder filled: an artboard holding one instance, and its square beside it.
2. Write each new board as a top-level artboard at its place under the card, or move an existing one there: `move_nodes` to `root`, then `left` and `top` with `update_styles` (`known-issues.md`).
3. A board moved out of a container picks up its old ring or loses `height: fit-content`: take the ring off with `boxShadow: 'none'` and set the height again.
4. A card's wording changes with `update_props` on its instance. A head or a note added later goes into the instance's slot (`templates/README.md`).

## Moving a decision on

1. Read the calls and the open comments (SKILL.md), and say back to the person any call that was only in a square's setting. A card whose square is set is ready, along with any design comments on its boards. Archive is skipped: its cards keep their squares as drawn, as a record.
2. **A yes:** its boards go below the Canonical design rule, take their numbers (SKILL.md, Numbering), any board they replace goes to Archive under its own number, and the card is deleted, its square with it.
3. **A pick:** the winning boards go below the rule as above. The losing boards and the card go to Archive as that subject's group, the card's title retexted "· not chosen" with `update_props`.
4. **A no:** the boards and the card go to Archive.
5. **A send back:** the boards move up to Scratch, renamed with `· earlier` on the end, and the card is deleted. Claude draws the new boards in their place, never over them, under a new card, its square waiting. The square that was set is never put back.
6. **Earlier boards** wait in Scratch until the design that followed them is taken or turned down, then go to Archive with that subject's group.
7. Before deleting a card or moving it off the page, check it for open comments (`known-issues.md`).
8. A theme card whose decisions have all moved on is deleted, and the band closes up.

## Checking it

- **Read back the place of everything written or moved,** with `get_node_info`, against the place it was given: Paper puts a board elsewhere when its place overlaps something, and only a note in the result says so (`known-issues.md`). Then check that every card has its boards beneath it, and that nothing stands on a rule or past the end of the band.
- Screenshot each card at 0.5.
- **Check the band at low zoom on a throwaway artboard,** since a page root can't be screenshotted (`known-issues.md`):
  1. Write a freeform artboard (`display: block`), filled with `--color-paper-page`, sized to the band and its rules.
  2. Draw a stand-in for each card, board and rule at its page position less the check's origin: a card on `--color-paper-frame`, a board white, a rule in `--color-paper-rule`. Use positions and sizes read from the page, never the ones meant.
  3. Add a stand-in label over each where Paper draws its name. Paper's label is about 11px on screen, so a stand-in's type is 11px ÷ zoom: 110px for a check at 10%, its foot 40px above its node.
  4. Screenshot it, then delete it.
- Check that no label runs into anything and that the gaps are even.
