# Live views and interactive views

A terminal tool draws in one or both of two ways, and each asks different things of the design, the
build and the tests. A tool with both (a run that draws in place, then a browser to drill into what
it did) designs, builds and tests each by its own rules, in one look.

## Live views: in the terminal's normal flow

What a command prints as it runs: steps settling, a spinner, a bar, a question, then the close. It
lives in the scrollback afterwards, so it must read as a record too.

**The rules a live view keeps:**
- **Settled lines never change.** Only a live region at the bottom is redrawn.
- **The redraw:** move the cursor up the region's height (CSI n A), erase below (CSI J), draw the
  region again. This is the only cursor movement up. No alternate screen, no clearing the screen.
- **The region's height is always its line count.** The renderer wraps hanging text itself, so no
  line it writes wraps on the terminal; a live line too long for the width is cut instead. The width
  is read again at each redraw.
- **The region never grows past the terminal's height less one row** (24 rows when the terminal
  gives none): the cursor can't go back into lines scrolled away. What wouldn't fit settles as lines
  instead.
- **Around anything else that writes to the terminal** (an editor, a subprocess asking for a
  password), the region is erased first and drawn again after.
- **Narrow, short or dumb terminals** (below the layout's least width or height, or `TERM=dumb`) get
  no region: lines only settle, a step printing as it starts and again as it ends.
- **Not a terminal** (stdout piped): plain output, which is its own contract, kept byte for byte by
  its own goldens.
- **Signals:** an interrupt prints what was held and what to do next, then a cancelled line, restores
  the terminal and exits 130 or 143. The cursor, hidden while a spinner runs, is shown again on every
  exit.

**Designing it:** draw a run at several moments: just started, mid-run with a step running, a
question waiting under the plan, a failure and its unwind, the close. Draw the scrollback as it
stands at each moment, not only the region.

**Testing it:**
- The renderer as pure functions from rows to lines, at named widths, colour off; and each element's
  exact escape codes with colour on.
- The region by its exact writes: the cursor-up count, the erase, the redraw.
- Whole runs driven by fixed events through a **virtual terminal** that applies what's written as a
  terminal would (newlines as carriage return and line feed, CSI A, C and J, wrapping, scrollback),
  and refuses anything it doesn't model. Its grid, scrollback included, is the golden frame.
  `frametest.Terminal` is the Go form (`references/golden-frames.md`); termgrid's `read_ansi` applies
  the same set, so a real run's captured output reads into a canvas for Paper.

## Interactive views: the screen is the program's

Full-screen views (Bubble Tea in Go) or prompts and selects drawn in the flow (@clack/core in
TypeScript). The user moves and drills in; the view redraws whole.

**The rules an interactive view keeps:**
- **Nothing is cut that can't be scrolled to,** and the view says what's out of view in its own
  words: `▼ 2 more below`, `↑ 3 more`.
- **The key line** says the keys that work here, short of room dropping whole hints from the right.
- **The chosen row** has a mark (`▸`, `▌`) as well as a band, so it reads without colour.
- **Moving between views leaves nothing behind**, and leaving restores the terminal.
- **Every view works at every size the spec lists,** short ones included (`references/width.md`): parts
  give way in a stated order, then the view scrolls.
- A prompt drawn in the flow erases itself on an answer, and what follows reports the outcome in its
  place.

**Designing it:** draw each view at rest, with the cursor deep in a long list, drilled in each level,
filtered or searched, empty, loading, and at the narrowest and shortest sizes.

**Building it so frames can be drawn from it:** a capture tool beside the program (a
`cmd/capturetool`) builds the real model with every seam faked: fixed data, a clock that stands
still, timers that never fire, the terminal's size and background given. A fixture is a moment: a
world, a size, and the keys pressed to reach it. It's named after the frame it draws (`plan-
resources-108x44`). `--fixture <name> --print [--ansi] [--size WxH]` prints a frame; `--frames
<dir>` writes the goldens. The program's own binary never imports the fakes.

**Testing it:** each fixture named after a frame is held to that frame cell for cell; the sweep draws
every view at every size the spec lists and runs the width checks.

## Mock-ups from the real renderer

Once a renderer exists, the next round of looks starts from what it draws rather than from a second
model of it, which can drift from the code it stands for: print the fixture with `--print --ansi`,
read it with `termgrid.py read` (or `termgrid.read_ansi`), and change only what the round changes.
For a tool with no renderer yet, round 1 is drawn in termgrid alone, and later rounds can start from
the build.
