# Width and height

A tool is used in terminals of many sizes: panes on a desktop, a laptop, a phone, a tablet. A design
is drawn at the sizes that change its layout, and the build is tested at all of them.

## The sizes the spec records

The spec (`design/terminal-ui.md`, from the template) lists the sizes the person works at: every
terminal, pane and device they run the tool in, each as columns by rows and where it is, and the
narrowest width a layout must hold. Ask for them in stage 1 if nothing records them yet, and draw
and test at those, never at sizes assumed. An example list:

| Size | Where |
|---|---|
| 80 × 24 | A default terminal window |
| 100 × 30 | A laptop's split pane |
| 180 × 50 | A desktop pane |
| 60 × 40 | A phone upright |
| 60 × 20 | A phone upright, the keyboard up |
| 120 × 18 | A phone on its side |
| 50 columns | The narrowest layout, at the height the view needs |

- **Looks in Paper:** draw each look at a narrow, a middle and a wide size from the list at least,
  plus any size where the layout changes form, and one short height for an interactive view.
- **Golden frames:** a frame at each width where the layout takes a different form.
- **The sweep test:** every view at every size the spec lists, and the narrowest width.
- **VHS review:** the tapes at the sizes a slice changes, at least one narrow and one wide.

## A fluid layout

- **Every part has a least, a natural and a most width.** The parts are laid out at their leasts,
  and what's past them goes to the parts in a stated order, each up to its natural, then its most.
- **Narrowing drops whole parts in a stated order**, and the spec says the order: a column, then
  another, then a part folds under its heading. Never every part shrinking at once.
- **A name is cut only below its natural,** with an ellipsis, from the end or from the start (a path
  keeps its last folders: `…/infra/network`), never while its row has room to spare.
- **A short terminal gives way in order too:** the sections that can fold fold to their headings
  first, then the view scrolls. The key line and the title stay.
- **What's out of view is said,** in the view's own words: `▼ 2 more below`, `… 3 more skills`.
- **A live view fits every line it writes to the width,** reading the width at each redraw, and has
  a narrow form below its least width (details on a line of their own under their names, times
  dropped).
- **Wide terminals don't stretch a part past its use:** a bar beside words is at most 40 cells. A
  live view of rows and prose sets a most width for its whole layout (100 columns works well), and
  reaches the right edge as it would in any wider terminal.

## The four sweep checks

A test draws every view at every size the spec lists and finds where a view breaks a rule of the
fluid layout, the sizes held in one list the test reads. termgrid's `sweep()` runs the same checks
on a drawn frame, so the looks are checked before they're built.

1. **A cut name with room.** A known name cut short (`work-tea…`) on a row with more blank cells at
   its end than the cut took. The names are the world's: accounts, projects, units, resources. An
   ellipsis after something that isn't a name's start (`3m…`, prose cut short) isn't a name cut.
2. **A fold with rows spare.** A part out of view (folded to its heading, `no room at N rows`, `▼ N
   more below`) while 3 or more rows are blank at the view's foot.
3. **Nothing drawn.** A view with 6 or more rows that draws none of what it's for: a tree with no
   node, a plan with no unit, a run with no step.
4. **A wasted third.** The view's content, rules and the keys at their ends left out, reaches less
   than two thirds of the width. A live view past its most width is judged at that width. Output
   that is short by nature (a one-line confirmation, `note`'s reply) breaks it at every width: put
   it on the list below rather than padding it.

**What the design draws on purpose** that a check would take for a break goes on a list, each entry
saying what the design draws, the rule, the views and the sizes, and for a cut, the cuts as drawn.
The test fails on a listed break that's no longer drawn, so the list holds only what is. A view whose
parts are all at their natural widths, so short of two thirds is no waste, is named with its reason.
Adding a view or an entry with its reason is the rule working, not a loosening.

A break the sweep finds in a look is a design question for the round, not a threshold to tune.
