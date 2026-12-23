# The terminal-UI spec

`design/terminal-ui.md` in the tool's repo is where a terminal design is settled and what the build
works from. It's written in two stages: before the looks, to say what to draw and what to ask; after
the person picks, to settle the look and how it's built. Start from `templates/design/terminal-ui.md`.

## How it reads

- Settled statements, present tense: "A node's row is the mark, two spaces, the name bold in a
  14-column name column". Never "should" or "could".
- Concrete numbers: columns, rows, milliseconds, hex values, the order things give way in.
- Each glyph, colour and word named exactly as drawn, in backticks: `✓`, `▸ work-team…`, `#5FD7AF`.
- What stays the same is said as plainly as what changes: plain output byte for byte, exit codes,
  the questions asked and their keys, wording but where a row needs it.
- A bold lead-in per paragraph (`**The frame.**`) so a section can be found and quoted.

## Stage 1: before the looks

Written before anything is drawn. It holds:

- **Scope.** Which output changes (usually the interactive terminal alone) and which stays byte for
  byte (plain mode, machine output, JSON, exit codes).
- **The screens to draw.** Every look draws the same set, so they compare. Pick the moments that
  stress a design: the common path mid-run, a question waiting, a failure, the close, the longest
  names, the most items, the narrowest width, the shortest height. For each: what state it shows,
  the world it's drawn over, and the sizes. For a tool with both kinds of view, draw both: a live
  run mid-flight and closed, and each interactive view at rest and drilled in.
- **The sizes.** Every terminal, pane and device the person runs the tool in, each as columns by
  rows, and the narrowest width a layout must hold (`references/width.md`). Ask for them if nothing
  records them yet; every later step draws and tests at these.
- **The rules every look keeps.** What no look may break, so the person judges the looks on their idea
  alone: a one-space margin, the terminal's own colours for statuses, meaning never by colour alone,
  commands to copy on lines of their own, nothing cut that can't be scrolled to, the widths and
  heights it must work at, the glyph set (box drawing and shapes, no emoji unless chosen).
- **The open product questions for the person.** Each with your recommendation and why. Ask them one at a
  time, and record each answer where the tool logs decisions.
- **The looks.** Three or four, each named for its idea in a word (such as Tree, Rail and Receipt),
  each one sentence on what it tries.

Then draw the looks (`references/paper.md`) and ask the person to pick, with a recommendation.

## Stage 2: after the person picks

Stage 1's sections give way to the full spec. The opening paragraph says what the output was, that
the looks were drawn, in which Paper file, on what date, and which the person picked and what its idea is.
Then these sections, each settled before the build starts. Leave out a section that doesn't apply
only by saying so in a line.

| Section | What it settles |
|---|---|
| **Scope** | What changes, what stays byte for byte, and the fixes in every mode the switch carries |
| **The frame** | The margin, the header line (left and right, what gives way first short of room), the layout's width range and its default with no terminal width |
| **The marks** | A table: mark, colour, meaning. Every state gets a mark of its own, so meaning never rests on colour |
| **Rows and structure** | A row's columns and their widths, how children hang, how blocks line up when rows stream in |
| **The live region** | What redraws in place and what settles, how it's redrawn, its height limit, what happens around an editor or a subprocess, and narrow or dumb terminals (`references/views.md`) |
| **Progress** | Spinners (glyphs and frame rate), bars, counts, running text, what a finished step leaves behind |
| **Questions** | Layout, key hints, the default key, single keypress or typed line, what an answer leaves behind, cancel |
| **Failure** | How a failed step reads, captured output under it, unwinding, what the close claims after a failure |
| **Next steps** | Remedies collected after the run, each a lead line and a command on its own line, copyable |
| **The close** | How every run ends: the end line, a tally, the elapsed time, a URL; which endings print nothing more |
| **Colour** | The colour model (`references/colour.md`), the accent at each colour depth, bold and faint, `NO_COLOR` |
| **Width** | Everything fits: what wraps, what's cut and from which end, what drops below which width, how control characters in shown text are made harmless |
| **Per command** | Each command's start, steps or views, questions and end, in the look's terms |
| **The output seam** | The interface the program draws through (a presenter, a `Ui`), the events or calls it takes and what each carries, and what goes |
| **Testing** | Renderer tests at named widths, the live region's exact writes, golden runs, golden frames (`references/golden-frames.md`), plain mode's goldens unchanged |
| **Pictures** | The demo world, the tapes, the art, the review tapes (`references/vhs.md`) |
| **Out of scope** | What this design deliberately doesn't do: an ASCII fallback, colour settings, a `--no-color` flag |
| **Known limits** | What the design leaves imperfect and why: a terminal narrowed mid-run, emoji widths, job control, programs that ask on the terminal mid-step |
| **Build** | The slices, in order, as a stack of PRs: what each delivers, what runs in parallel, which review each gets, and how the tapes check each slice |

### The build slices

The shape that has worked:
1. **The seam's payloads.** The program hands the presenter everything the new look draws, while
   the old look still draws from it and plain output stays byte for byte.
2. **The demo world and tapes,** recording today's look, beside slice 1, so every later slice can
   check itself against recordings.
3. **The renderer,** built beside the old one and not yet wired in: colour levels, width and
   wrapping, every element, the live region writer or the prompts, and the golden-frame harness.
4. **The switch,** a slice per command or view, each writing its golden frames and recording its
   tapes, checked by eye before review. The last slice deletes the old look and puts the art in the
   README.
