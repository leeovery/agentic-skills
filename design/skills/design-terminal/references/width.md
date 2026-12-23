# Size and layout

## The sizes

The spec lists the sizes the person works at: every terminal, pane and device they run the tool in,
each as columns by rows, and the narrowest width a layout must hold. Ask for them if nothing records
them, never assume them. A phone has three: upright, upright with its keyboard up, which takes half
the rows, and on its side, wide and very short.

**They're where the layout is checked, not what it's designed to.** It's fluid, and fills whatever
it gets. Use them so:

- **Looks:** a narrow, a middle and a wide size, any size where the layout changes form, and one
  short height for an interactive view.
- **Golden frames:** one at each width where the layout takes a different form.
- **The sweep:** all of them, and the sizes between ("The sweep", below).

## A fluid layout

- **Every part has a least, a natural and a most width.** Parts are laid out at their leasts, and
  the room left goes to them in a stated order, each up to its natural, then its most.
- **No breakpoints but one:** the chrome round the views (the title row, tabs, the status and key
  lines) may take short forms below one width (100 columns, say). Everything else fits the room it has.
- **Narrowing drops whole parts in a stated order,** never every part shrinking at once.
- **A name is cut only below its natural,** never while its row has room to spare: from the end, or a
  path from its start, keeping its last folders (`…/infra/network`).
- **A number is never cut,** as a number cut short reads as another number. It's given the cells of
  a stated bound, and past the bound says so: `999+`.
- **A short terminal gives way in order too:** a section goes to its heading and first two lines, then
  to its heading, then the view scrolls. The title and the key line stay.
- **Bars and charts take the width.** A part that grows fills its row, with no cap. Rows of prose do
  stop: a live view sets a most width for its whole layout (100 columns works well).
- **One blank row between landmarks,** never two. The ones under the title and over the key line stay
  as rows run short: the view scrolls instead.

## Nothing shifts

- **The layout comes from the size, the settings and stated bounds, never from the values on
  screen,** as columns that move while figures change can't be read. A table sized from its rows
  measures every row it holds, not the ones in view, and a block whose rows stream in fixes its
  columns as it opens.
- **A value that changes keeps room for its widest form** (`loading…`, a spinner, a state's longest
  word), so nothing beside it moves.
- **A column nothing fills** is left out of a block that prints once, and kept in a live view, where
  a value may still come.

## Alignment

- **Marks after names line up down the list:** they end at the name column's edge, one cell before
  what follows, whatever each name's length.
- **Left edges line up down the screen,** and a test holds the header's first printed column to the
  sections', as each element can pass alone and still sit two cells off its neighbour.

## In the terminal's flow

- **Nothing goes in the last column.** After a glyph there the cursor waits to wrap, and terminals
  differ on what the next erase does: some take that glyph with it. No line ends in unpainted spaces
  either, as they're copied with the text. A full-screen view paints to the edge.
- **Below its least width a live view takes a narrow form:** each detail goes on a line of its own
  under its name, and the times drop.
- **Where the tool breaks a line:** after a `/`, never before a `/` or a `,`; and a count stays with
  its noun, as `…` does with its count (`… 3 more skills`).

## The sweep

A test draws the views at many sizes and finds where one breaks a rule.

**What it draws.** Every view at every size the spec lists and at its narrowest width, and one
fixture for each kind of page over a full grid: a dozen widths from 20 columns to past the widest,
by a dozen heights from 8 rows, as breaks fall between the listed sizes. One world has every name at
its longest.

**The rules.** termgrid's `sweep()` runs the first four on a drawn frame, so the looks are checked
before they're built; a break found there is a question for the round.

1. **No name cut with room:** a name of the world's cut short (`work-tea…`) on a row with more blank
   cells at its end than the cut took. An ellipsis after anything else (`3m…`, prose) isn't a name cut.
2. **No fold with rows spare:** a part out of view (folded, or `▼ N more below`) while 3 or more rows
   are blank at the view's foot.
3. **Something drawn:** a view with 6 rows or more draws some of what it's for.
4. **No wasted third:** content, rules left out, reaches at least two thirds of the width, or of the
   layout's most width.
5. **It fits:** a full-screen view draws exactly the terminal's rows, each exactly its width.
6. **It keeps its chrome:** the title and the key line are never drawn over.
7. **Everything is reached:** the cursor's row shows, and each row scrolled to can be seen.
8. **No panic** at any width from 1 up, with every key pressed.

Measure with a different width library from the renderer's, or a miscount cancels itself out. Test
the sweep too, on planted rows that break each rule and near misses that don't, as a check that finds
nothing looks the same as one that's broken.

**The breaks it finds** are fixed, or listed with a reason, the rule, the view and the sizes:

- **By design:** what the design draws on purpose that reads as a break, such as a one-line reply that
  leaves the width empty. A listed cut names the cut as drawn.
- **At a size nobody works at,** extreme or in between: a small cut stays listed rather than earning a
  tweak to the layout, since tuning each odd size never ends.
- **Owed a fix:** a break at a listed size or an ordinary one, until its fix lands.

A listed break that's no longer drawn fails the test, so the list holds only what is. Adding an entry
with its reason is the rule working, not a loosening.

Sweeps are the slow part of a suite. Run them without the race detector, which has cost ten times the
time, give them a timeout of their own, and keep to the sizes and fixtures that tell the rules apart.
