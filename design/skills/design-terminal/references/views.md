# Live views and interactive views

A tool with both (a run that draws in place, then a browser to drill into what it did) designs,
builds and tests each by its own rules, in one look.

## Live views: in the terminal's normal flow

What a command prints as it runs: steps settling, a spinner, a bar, a question, then the close. It
stays in the scrollback, so it must read as a record too.

- **Settled lines never change.** Only a live region at the bottom is redrawn: the cursor up the
  region's height (CSI n A), erase below (CSI J), draw it again. No other move up, no alternate
  screen, no clearing the screen.
- **The region's height is always its line count.** The tool wraps hanging text itself and cuts a
  live line that's too long, reading the width again at each redraw, as one line the terminal wraps
  puts every later redraw out.
- **The region never grows past the terminal's height less one row** (24 rows when the terminal
  gives none), as the cursor can't go back into lines scrolled away. What wouldn't fit settles as
  lines instead.
- **The region's own frame holds still** from the plan to the close. Marks say where the run is; no
  rule or gap walks down the screen as it goes.
- **Every step that does work draws running,** however quick it usually is, network checks and hooks
  included, as a view that sits still while the tool works reads as hung.
- **Around anything else that writes to the terminal** (an editor, a subprocess asking for a
  password), the region is erased first and drawn again after.
- **Text to copy** (a command, a URL) goes on a line of its own, never cut and never wrapped by the
  tool, and prints once the region has gone.
- **Narrow, short or dumb terminals** (below the layout's least size, or `TERM=dumb`) get no region:
  a step prints as it starts and again as it ends.
- **Not a terminal** (stdout piped): plain output, a contract of its own. Its own goldens keep it
  byte for byte, and one test holds it to no escape codes and no carriage returns. ASCII alone is the
  spec's choice: right when only machines read it, impossible when it prints people's names.

**Draw it** just started, mid-run, with a question waiting, failing and unwinding, and closed, with
the scrollback as it stands at each moment, not the region alone.

**Test it** three ways: the renderer as pure functions from rows to lines, colour off, with each
element's exact escape codes in a few tests with colour on; the region by its exact writes; and
whole runs driven by fixed events through a virtual terminal, whose grid, scrollback included, is
the golden frame (`references/golden-frames.md`).

## Interactive views: the screen is the program's

Full-screen views, and prompts and selects drawn in the flow. The user moves and drills in; the view
redraws whole.

- **Nothing is cut that can't be scrolled to,** and the view says what's out of view: `▼ 2 more
  below`, `↑ 3 more`.
- **The chosen row has a mark** (`▸`, `▌`) as well as a band, so it reads without colour.
- **The key line** says the keys that work here, dropping whole hints from the right when it's short
  of room, and `?` lists them all. One keymap drives the key line, the help and the dispatch, or a
  test holds them together, as they drift apart otherwise.
- **The screen says only state.** How to read it goes in the `?` help, and a page that can't be read
  without its help is redesigned, not explained.
- **Nothing moves under the cursor.** Rows aren't reordered by activity, and once the user has
  pressed a key, a late load changes neither the page nor the chosen row.
- **A text input shows its state by outline and cursor,** never a fill: a fill covers whole cells,
  so a full-width one is a solid bar that hides the cursor. Fixed-width chips can fill.
- **A prompt in the flow erases itself on an answer,** and what follows reports the outcome in its
  place.

**Draw it** at rest, with the cursor deep in a long list, drilled in each level, filtered, empty,
loading, and at the narrowest and shortest sizes.

## Motion

- **Motion shows a change where it happens,** and nothing is said by motion alone, as a still frame
  and a colourless one have to say it too.
- **No frame is drawn that nobody can see:** none for what's scrolled away or under a card, and none
  while nothing changes. A view that animates stops after a stretch without input (10 minutes, say)
  and only keeps its data fresh. Go by input, never by the terminal's focus: a dashboard on a second
  screen is watched without it.
- **Show motion moving** when the person has to judge it, played in a page or in the terminal, as
  neither a frame nor a design tool shows it.

## The capture tool

A program beside the tool (a `cmd/capturetool`) that builds the real model with every seam faked:
fixed data, a clock that stands still, timers that never fire, the terminal's size and background
given. Nothing of the real tool runs, so it's safe beside a live copy.

- **A fixture is a moment:** a world, a size, and the keys that reach it, named after the frame it
  draws (`resources-drilled-108x44`). The keys are declared on the fixture, so the printed frame, the
  golden and the tape can't drift apart.
- **A moment of motion is reached by setting the clock to it,** never by waiting for it. Do the
  model's first read before the program starts, so there's no first paint to race.
- **The flags:** `--fixture <name>` runs it live, `--print [--ansi] [--size WxH]` prints a frame,
  `--frames <dir>` writes the goldens.
- **The tool's own binary never links the fakes,** and a test holds it to that.

## Mock-ups from the real renderer

Once a renderer exists, the next round starts from what it draws rather than from a second model of
it. Print the fixture with `--print --ansi` (or capture a run), read it with termgrid's `read_ansi`,
and change only what the round changes. Where the round script lays out the built screen itself,
hold it to the build with `compare` before changing anything. Fixtures made only to capture a
starting point stay in a scratch checkout, never committed.
