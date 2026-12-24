# Golden frames

Once the person picks a look, its frames become golden frames, and the build is held to them cell for
cell. Once built, a golden frame is a snapshot of what the build draws, and only a redesign goes back
to a round of looks.

**A change that alters a screen on purpose regenerates its frames in the same change,** and the diff of
the `.txt` shows the reviewer what moved. A frame that changes when nothing meant it to is a
regression to fix, never a frame to rewrite.

## The format

A frame is two files by one stem, in the package's `testdata/frames/` or its like:

- **`<stem>.txt`**: its glyphs, a line a row, each line's trailing blanks trimmed, a newline at the end.
- **`<stem>.ansi`**: its cells as SGR and glyphs, rows joined by newlines, no newline after the last
  row, so `cat` in a terminal its size shows it without scrolling.

The stem names the view, its state and its size: `plan-applying-100`, `resources-drilled-108x44`. A
width alone where the height is the view's usual; `WxH` where the height matters. A round's frame is
copied in under such a name, its look's dropped.

## The test

1. **Parse the ANSI as a terminal reads it,** and fail on what can't be read so (an escape that's
   neither SGR nor a link, an unknown attribute, an underline outside a link, a control character)
   rather than guess. A glyph is one code point, one cell wide or two: one made of several fails, as
   terminals disagree on its width, unless the spec chose such glyphs.
2. **Compare every cell:** glyph, foreground, background, bold, faint, reverse and link. Skip only
   what nobody can see, a blank's foreground and weight, but do compare the foreground of a reversed
   blank, which shows as a block, and the link of any blank, which can be clicked.
3. **Allow for how a terminal fills in:** a drawn row shorter than the frame's is blank to its width,
   and where the tool paints its own canvas, an unpainted cell counts as the canvas. A wider row, or a
   row more or fewer, fails.
4. **Fail with the first 20 differences,** a line each with its row, column and both cells, then how
   many more.
5. **Hold the files to each other:** each `.ansi` reads to its `.txt`, at the size its stem names, and
   a frame nothing draws fails: draw it, or delete it.
6. **An update run, asked for by a flag, writes the frames again,** leaves alone any whose cells match,
   and deletes the ones nothing draws.

## What makes a frame drift

Draw frames in process, from inputs that can't vary:

- **Fix the clock, the data, any hash or random id, and the spinner's frame.**
- **Pin the environment:** the time zone, the locale, `HOME`, `TMPDIR` and `NO_COLOR`. Paths and glyph
  widths come from it, and a frame that passes on one machine fails on the next
  (`references/known-issues.md`).
- **Name the frames' theme in the test,** apart from the tool's default, so a new default rewrites no
  frame.
- **Draw each one twice, from sample data built separately,** and once more under another `HOME`. That
  catches state one draw leaves for the next, unordered data, and a path that leaked in.

## In any language

The test writes what the view draws to a file, and termgrid, copied beside the tests, is the terminal
and the check, steps 1 to 4 above:

```bash
termgrid.py read run.ansi --key run-midflight-62 --width 62 --height 24 --out "$TMP"
termgrid.py compare testdata/frames/run-midflight-62.ansi "$TMP/frames/run-midflight-62.ansi"
```

`read` applies the output as a terminal that size would, its scrollback included (`--screen` leaves
that off), and writes the frame's two files, which an update copies over the old. `compare` exits 1
and says what differs; a tool that paints its canvas gives it as `--ground`. A Python test imports
`read_ansi`, `compare` and `describe` instead. Links are skipped, so hold those by their exact escape
codes in the renderer's own tests.

A framework that keeps a buffer of cells can be read without the escape codes: Ratatui's `TestBackend`
buffer, the segments in Textual's strips (`render_line`), and Rich's `Console.render_lines`.

## Go

A test-support package that only tests import, so it never links into the binary, such as
`internal/presenter/frametest/`. A full-screen tool can keep it beside its capture tool
(`references/views.md`), a `cmd/capturetool`, whose fixtures are named after frames.

```go
// Package frametest holds drawn terminal output to golden frames cell by cell.
package frametest

type Colour string // "default", "ansi:6", "256:79", "#5FD7AF", as the SGR says
type Pen struct {
	FG, BG               Colour
	Bold, Faint, Reverse bool
	Link                 string
}
type Cell struct { Glyph string; Pen } // a wide glyph's second cell has Glyph ""
type Grid [][]Cell

func Parse(frame string) (Grid, error)                // SGR, links and newlines; anything else an error
func (g Grid) Text() []string                         // a line a row, trailing blanks trimmed
func Compare(frame, drawn Grid) ([]Difference, error) // the cells that differ, counted from 1
func Describe(name string, diffs []Difference) string // the first 20, then how many more

// Check holds each frame drawn, by name, to the one dir keeps, cell for cell, and fails
// on a kept frame nothing draws. Run with -update, it writes the ones that differ.
func Check(t *testing.T, dir string, drawn map[string]string)

// Terminal applies writes as a terminal width × height would (CR, LF as CRLF, CSI A, C,
// J, SGR, wrapping, scrollback) and holds the first thing it can't apply as its error.
func NewTerminal(width, height int) *Terminal
func (t *Terminal) Write(p []byte) (int, error)
func (t *Terminal) Err() error
func (t *Terminal) ANSI() string // scrollback then screen, for Check
```

Widths come from `github.com/rivo/uniseg`, which no locale or environment variable changes. A live
view's test drives a whole run through the virtual terminal:

```go
func TestRunFrames(t *testing.T) {
	term := frametest.NewTerminal(100, 40)
	p := presenter.New(term, presenter.WithClock(fixedClock), presenter.WithWidth(100))
	applyRun(p) // fixed events: a whole run, start to close
	if err := term.Err(); err != nil {
		t.Fatalf("the terminal was written what it can't apply: %v", err)
	}
	frametest.Check(t, "testdata/frames", map[string]string{"apply-100": term.ANSI()})
}
```

For a full-screen view, the frame is the view's own string at a size (Bubble Tea's `View()`), drawn
by the capture tool's fixture of that name. Run the size sweep (`references/width.md`) without `-race`,
which has cost ten times the time.

## TypeScript

A headless xterm (`@xterm/headless`, `convertEol: true`) stands in for the terminal, wired to a fake
stdin (keys written to it, raw mode recorded) and a capturing stdout. A golden run drives a whole
command through the real terminal UI at 100 columns with a fixed clock, pressing keys as the words
they answer appear.

Read the buffer into the same cells, scrollback included, and keep a `.ansi` and `.txt` per frame,
written again under an `UPDATE_FRAMES=1` environment variable: `buffer.active.getLine(y).getCell(x)`
gives `getChars()`, `getWidth()`, `isBold()`, `isDim()`, `isInverse()`, and `isFgRGB()`,
`isFgPalette()` or `isFgDefault()` with `getFgColor()`, and the same for the background. Its cells
don't say what they link to, so hold links by the exact escape codes in the renderer's own tests.
