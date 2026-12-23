# termgrid, the frame generator

`scripts/termgrid.py` draws terminal screens as grids of cells and writes them out three ways: HTML
Paper draws as a terminal does, golden frames (`.txt` and `.ansi`), and a preview page. It reads a
real build's ANSI output into the same grid, compares two grids cell for cell, and runs the width
checks. Python 3 standard library only. `scripts/example.py` is a complete round of one frame.

## Where it lives in a tool

Copy `termgrid.py` into the tool's `design/paper/` and commit it with the round scripts, so every
round redraws from the repo alone and the FINAL page's generator of record stays runnable:

```
design/
  terminal-ui.md
  paper/
    termgrid.py
    round1/round1.py       draws round 1; its outputs beside it
    round2/round2.py
```

A round script puts its parent on the path and imports it:

```python
import os, sys
sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..'))
import termgrid as tg
```

The outputs (`frames/`, `paper/`, `jobs/`, `preview.html`) are written each run; commit the round
script and leave its outputs out (a `.gitignore` in `design/paper/`), apart from a FINAL round's
`frames/`, which become the golden frames.

## The model

- **A colour** is written as the SGR that sets it says: `'default'` (the terminal's own foreground or
  background), `'ansi:0'` to `'ansi:15'` (or a name: `'cyan'`, `'brightBlack'`), `'256:N'`, or
  `'#RRGGBB'`. A tool that draws in the terminal's own colours and one accent uses the first three
  and one hex; a themed tool uses hex throughout (`references/colour.md`).
- **A Pen** is what a glyph is drawn in: `tg.pen(fg, bg, bold=, faint=, reverse=)`.
- **A Theme** is the terminal: background, foreground and sixteen colours, the same values as
  `look.tape`'s `Set Theme`. `tg.NORDFOX` and `tg.NORD` are built in;
  `tg.Theme.from_vhs(line)` reads any `Set Theme` line. Paper's HTML resolves every colour through
  it; faint is drawn halfway from the ink to its ground, as Ghostty draws it.
- **A Canvas** is W × H cells, each `(glyph, Pen)`. A wide glyph takes two cells, the second
  `''`; a combining mark joins the glyph before it. Its `styles` map names to pens, so a frame says
  what the tool's code says: `'accent'`, `'dim'`, `'text.muted'`.

## Drawing

```python
STYLES = {'accent': tg.pen('#7DCFB6', bold=True), 'dim': tg.pen(faint=True),
          'bad': tg.pen('red'), 'bold': tg.pen(bold=True)}
c = tg.Canvas(80, 24, STYLES)
c.line(0, ' {accent|harbour} {dim|─} plan»{dim|~/infra · v0.1.0}', right=79)
c.put(1, 2, '✗', 'bad'); c.put(3, 2, 'network', 'bold')
c.right(79, 2, [('4.1s', 'dim')])
c.box(1, 4, 78, 6, 'dim', title='RESOURCES', title_style='bold')
c.band(5, '#3E4A5B', 2, 78)                 # a selected row's ground, its glyphs kept
c.bar(20, 8, 30, 0.42, 'accent', track='─', track_style='dim')
```

| Call | Does |
|---|---|
| `put(x, y, text, style)` | Writes text from column x; returns the column after it. Past the right edge is an error unless `clip=True`: the terminal bounds the design |
| `run(x, y, [(text, style), …])` | Writes parts left to right |
| `right(x_end, y, parts)` | Writes parts so they end at `x_end` |
| `markup(x, y, '{style|text} plain')` | Writes markup |
| `line(y, s, left=0, right=None)` | Writes a row of markup; one `»` pushes what follows to end at `right` |
| `fill(x, y, w, h, style, glyph=' ')` | Fills a block |
| `band(y, bg, x0, x1)` | Paints a row's ground, glyphs and inks kept |
| `hline`, `vline`, `box(kind='light'\|'heavy'\|'round'\|'double')` | Rules and boxes |
| `bar(x, y, width, fraction, style, track, track_style, glyph=None)` | A bar in eighths of a cell; with `glyph='━', track='─'`, a line bar in whole cells |
| `cell(x, y)`, `text(y)` | Reads a cell, a row's text |
| `txt()`, `ansi()` | The golden frame's two files |

**A themed tool** draws its styles from the theme's tokens and paints its canvas on every cell.
`tg.read_theme(text)` reads a `.theme` file (`token = #RRGGBB` a line) into `{token: hex}`. Pens take
the canvas as their ground, and `ground=` names the style every cell starts in and every unstyled
write takes:

```python
NORD = tg.read_theme(open('internal/theme/builtin/nord.theme').read())
def tok(fg, bold=False, bg='canvas'):
    return tg.pen(NORD[fg], NORD[bg], bold=bold)
STYLES = {'text': tok('text.secondary'), 'bold': tok('text.primary', True), 'dim': tok('text.muted'),
          'key': tok('accent.key', True), 'bad': tok('state.destructive')}
c = tg.Canvas(120, 30, STYLES, ground='text')
```

Copy a theme's tokens into the round script rather than reading another repo's file, so the round
redraws from its own repo.

`tg.cut(text, n)` and `tg.cut_left(text, n)` cut to n cells with an ellipsis at the end or the start;
`tg.width_of(text)` counts cells.

Draw every frame from functions of the world and the width, so the same screen comes out at every
size and a change is made once. Keep the world (names, numbers, times) in one place in the script,
consistent across frames: sums agree, the same clock everywhere.

## A round

```python
SIZES = ((80, 24), (120, 40), (200, 50))   # an example: the sizes the spec lists
r = tg.Round(os.path.dirname(os.path.abspath(__file__)), area='plan', theme=tg.NORDFOX)
r.add('readme', readme_canvas, '', name='READ ME')
for row, look in enumerate(LOOKS, 1):
    for w, h in SIZES:
        r.add(f'{look.key}-{w}x{h}', look.draw(w, h), f'{look.name} · {w}×{h} · a plan in flight', row=row)
r.write(sys.argv[1:])
```

A frame can take a theme of its own, `r.add(..., theme=DAYFOX)`, for a round that shows a look on a
dark and a light terminal: its artboard, title bar and chunks take that theme, and each theme's jobs
get their own drawing brief (`jobs/BRIEF-<theme>.md`). `tg.contrast(a, b)` gives the WCAG ratio of
two `#RRGGBB` colours, for the floors in `references/colour.md`.

Frames are numbered `area · N` along a row. A round of alternatives the person picks between by label
(1A, 1B, 2, 3A) gives each frame its label through `name=`, which takes the place of the number:
`r.add('1b-block-120', c, '', name='1B · watching a run · a live block', row=1)`.

`python3 round1.py` writes, beside the script:

| Output | What |
|---|---|
| `frames/<key>.txt` | The frame's glyphs, a line a row, trailing blanks trimmed: read these first |
| `frames/<key>.ansi` | Every cell as SGR, the pen reset at the end of each row that leaves it set, no newline after the last row |
| `paper/<key>/titlebar.html`, `01.html`… | The chunks Paper takes, eight rows each at most |
| `paper/<key>/rows.txt` | The structure `get_tree_summary` should show, a line a chunk |
| `preview.html` | Every frame as Paper will draw it, to open in a browser |

`python3 round1.py <page id> <file id>` writes `jobs/` too: `job_a.txt` and on, two frames each,
their `expected_*.txt`, and `BRIEF.md`, the drawing brief for an agent (`references/paper.md`).
Artboards are named `<area> · N · <what>`, numbered left to right, then down; their positions in the
job lines lay each `row` out under the one before.

Pass `stripes='┃'` to `Round` to draw that glyph as a stripe down its cell's middle third in Paper,
for a mark that must read as thick as the terminal draws it.

## Checking a frame

```python
breaks = tg.sweep(c, names=['work-team-plan', 'network'], view=(2, 22),
                  out_of_view=r'▼ \d+ more', draws=lambda rows: any('●' in r for r in rows))
```

`sweep` returns the width rules the frame breaks, as `(rule, what shows it)`: a cut name with room,
a fold with rows spare, nothing drawn, a wasted third (`references/width.md`). A view in the flow
that stops widening at a cap passes it as `most=120`, so a wide frame isn't counted as wasted past
the cap. Run it on every frame
at every size before drawing into Paper, and treat a break as a design question, not a number to
tune.

`tg.compare(frame, drawn)` lists the cells two canvases differ in, and `tg.describe(name, diffs)`
says the first 20, as the golden-frame test does.

## Starting from the build

```python
c = tg.read_ansi(open('captures/plan-120x30.ansi').read(), width=120, height=30, scrollback=False)
c.put(2, 10, 'redrawn row…', 'dim')       # change only what the round changes
```

`read_ansi(text, width=None, height=None, scrollback=True)` applies output as a terminal that size
would: SGR (bold, faint, reverse, the 16, 256 and 24-bit colours), newlines as carriage return and
line feed, carriage returns, tabs, the moves and erases a live region makes (CSI A B C D G H J K),
and wrapping at the width. OSC sequences, hiding the cursor and synchronised output draw nothing and
are skipped. Without a height, trailing blank rows are dropped, so a frame read back to compare
with its canvas passes the canvas's width and height. Anything else (italic, underline, the
alternate screen, scroll regions) is an error,
never a guess: capture the frame through the tool's print path rather than its live terminal
session. With no width nothing wraps; the canvas holds every row written, scrollback too, or the
screen alone with a height and `scrollback=False`.

## The command line

```
termgrid.py read <file|-> --key K [--width W] [--height H] [--screen] [--theme T] [--area A] [--what W] [--out DIR] [page file]
termgrid.py compare <frame.ansi> <drawn.ansi>      exit 1 and the first 20 cells where they differ
termgrid.py rows <paper/<key> dir>                 the expected row structure, from the chunks
termgrid.py theme <nordfox|nord|file>              the Set Theme line for look.tape
```

`read` turns a build's captured output straight into a frame, its chunks and a preview, ready to
draw into Paper. `compare` holds a build's output to a signed-off frame before the tool has a
golden-frame test of its own.
