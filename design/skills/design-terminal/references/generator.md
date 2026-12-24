# termgrid, the frame generator

`scripts/termgrid.py` draws terminal screens as grids of cells, reads a real build's output into the
same grid, compares two cell for cell, and runs the layout checks. `scripts/example.py` is a round of
a live and a full-screen view, short enough to start from.

## Where it lives in a tool

Copy `termgrid.py` beside the round scripts and commit both, so any round redraws from the repo
alone:

```
design/
  rounds/
    .gitignore             the outputs: frames/, preview.*, paper/, jobs/, __pycache__/
    termgrid.py
    round1/round1.py       draws round 1; its outputs beside it
    round2/round2.py
```

```python
import os, sys
sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..'))
import termgrid as tg
```

The picked round's `frames/` are copied into the build's tests (`references/golden-frames.md`).

## The model

- **A colour** is written as the SGR that sets it says: `'default'` (the terminal's own foreground or
  background), `'ansi:0'` to `'ansi:15'` (or a name: `'cyan'`, `'brightBlack'`), `'256:N'`, or
  `'#RRGGBB'`. A one-accent tool uses the first two and one hex; a themed tool uses hex throughout.
- **A Pen** is what a glyph is drawn in: `tg.pen(fg, bg, bold=, faint=, reverse=)`.
- **A Theme** is the terminal: `tg.Theme(name, background, foreground, colours)`, sixteen of them.
  `tg.NORDFOX` and `tg.NORD` are built in, and `tg.Theme.from_vhs(text)` reads a `Set Theme { … }` line
  or the tape holding it. A `Set Theme "<name>"` has to name one of those two.
- **A Canvas** is W × H cells, each `(glyph, Pen)`, a wide glyph's second cell `''`. Its `styles` map
  names to pens, so a frame says what the tool's code says: `'accent'`, `'text.muted'`.

**Draw a one-accent tool in the person's own terminal theme,** from their terminal's config
(`ghostty +show-config` prints Ghostty's whole). Where it can't be found, Nordfox stands in. Faint draws
halfway from the ink to its ground.

## Drawing

```python
STYLES = {'accent': tg.pen('#7DCFB6', bold=True), 'dim': tg.pen(faint=True),
          'bad': tg.pen('red'), 'bold': tg.pen(bold=True)}
c = tg.Canvas(80, 24, STYLES)
c.line(0, ' {accent|harbour} {dim|─} plan»{dim|~/infra · v0.1.0}', right=79)
c.put(1, 2, '✗', 'bad'); c.put(3, 2, 'network', 'bold')
c.right(79, 2, [('4.1s', 'dim')])
c.box(1, 4, 78, 6, 'dim', title='RESOURCES', title_style='bold')
c.band(5, tg.mix(tg.NORDFOX.background, '#7DCFB6', .22), 2, 78)   # the chosen row's ground
c.bar(20, 8, 30, 0.42, 'accent', track='─', track_style='dim')
```

| Call | Does |
|---|---|
| `put(x, y, text, style)` | Writes text from column x; returns the column after it. Past the right edge is an error unless `clip=True` |
| `run(x, y, [(text, style), …])` | Writes parts left to right |
| `right(x_end, y, parts)` | Writes parts so they end at `x_end` |
| `markup(x, y, '{style\|text} plain')` | Writes markup |
| `line(y, s, left=0, right=None)` | Writes a row of markup; one `»` pushes what follows to end at `right` |
| `fill(x, y, w, h, style, glyph=' ')` | Fills a block |
| `band(y, bg, x0, x1)` | Paints a row's ground, glyphs and inks kept |
| `hline`, `vline`, `box(kind='light'\|'heavy'\|'round'\|'double')` | Rules and boxes |
| `bar(x, y, width, fraction, style, track, track_style, glyph=None)` | A bar in eighths of a cell; with `glyph='━', track='─'`, a line bar in whole cells |
| `trim()` | Drops the blank rows at the foot, for a live view, and returns the canvas |
| `cell(x, y)`, `text(y)` | Reads a cell, a row's text |
| `txt()`, `ansi()` | The golden frame's two files |

`tg.cut(text, n)` and `tg.cut_left(text, n)` cut to n cells with an ellipsis at the end or the start,
a path at a folder. `tg.width_of(text)` counts cells, `tg.mix(a, b, t)` gives the hex t of the way
from a to b, and `tg.contrast(a, b)` the WCAG ratio of two.

**A themed tool** gives every pen the canvas as its ground, and `ground=` names the style every cell
starts in. `tg.read_theme(text)` reads a file of `token = #RRGGBB` lines into `{token: hex}`; keep the
file, or its tokens, beside the round, so it never needs another repo to redraw.

```python
NORD = tg.read_theme(open(os.path.join(HERE, 'nord.theme')).read())
def tok(fg, bold=False, bg='canvas'):
    return tg.pen(NORD[fg], NORD[bg], bold=bold)
STYLES = {'text': tok('text.secondary'), 'bold': tok('text.primary', True), 'dim': tok('text.muted'),
          'key': tok('accent.key', True), 'bad': tok('state.destructive')}
c = tg.Canvas(120, 30, STYLES, ground='text')
```

Draw every frame from functions of the sample data and the width, so one change reaches every size.
Keep the sample data (names, numbers, times) in one place, invented and consistent: sums agree, and
every frame tells the same time.

## A round

```python
SIZES = ((80, 24), (120, 40), (200, 50))   # from the spec's sizes
r = tg.Round(os.path.dirname(os.path.abspath(__file__)), area='plan', theme=tg.NORDFOX)
for row, look in enumerate(LOOKS):
    for w, h in SIZES:
        c = look.draw(w, h).trim()         # a live view: the rows the tool prints, and no more
        r.add(f'{look.key}-{w}x{h}', c, f'{look.name} · {w}×{h} · a plan in flight', row=row)
        print(look.key, w, h, tg.sweep(c, NAMES, view=(2, c.height - 1), most=100, height=h))
r.write(sys.argv[1:])
```

Frames are named `area · N · what`, numbered along each `row` and then down, so the person can say
"plan 3"; `name=` gives a frame a name instead, such as `'1B · a live block'` for alternatives picked by
label. A frame can take a theme of its own, `r.add(..., theme=DAYFOX)`, to show a look on a dark and a
light terminal.

`python3 round1.py` writes, beside the script, `frames/<key>.txt` and `.ansi`, and `preview.html`, each
frame under its name and each `row` on a line of its own. `--paper` adds the frames as Paper draws them
(`references/paper.md`).

**Judge the round before anyone sees it:** read the `.txt` files (every row its width, columns lined
up, nothing cut that the spec shows whole), then look at the preview page. To see it without a
browser window, in any headless Chromium (here on macOS), give it the size the script printed:

```bash
"/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" --headless=new \
  --screenshot=preview.png --window-size=<width>,<height> --virtual-time-budget=10000 file://$PWD/preview.html
```

The time budget lets the font load, or the text can come out blank. `cat frames/<key>.ansi` in a
terminal of the frame's size shows it as the build would.

## Checking a frame

```python
breaks = tg.sweep(c, names=['work-team-plan', 'network'], view=(2, 21), fills=True,
                  out_of_view=r'▼ \d+ more', draws=lambda rows: any('●' in r for r in rows))
```

`sweep` returns the rules the frame breaks, the first five of `references/width.md`, as `(rule, what
shows it)`. Run it on every frame at every size.

- **`view`** is the first and last row checked, counted from 0, both included: leave out the header and
  the key line.
- **`fills=True`** asks for the wasted third, for a full-screen view or one with a part that grows.
- **`most`** is a capped layout's most width, and **`name_most`** its name column's.
- **`height`** is the terminal's, for a live view, whose frame holds only its own rows: without it, a
  fold with rows to spare can't be seen.

`tg.compare(frame, drawn, ground=None)` lists the cells two canvases differ in, and `tg.describe(name,
diffs)` says the first 20. `ground` is the canvas a themed tool paints, which an unpainted cell counts
as.

## Starting from the build

Once a renderer exists, the next round starts from what it draws rather than from a second model of
it. Print a fixture (`references/views.md`) or capture a run, and change only what the round changes:

```python
c = tg.read_file('captures/plan-120x30.ansi', width=120, height=30, scrollback=False)
c.put(2, 10, 'redrawn row…', tg.pen(faint=True))
```

Where a round script lays out the built screen itself, hold it to the build with `compare` before
changing anything. Fixtures made only to capture a starting point are never committed.

`read_file(path, width=None, height=None, scrollback=True)`, or `read_ansi` on a string, applies output
as a terminal that size would: SGR, newlines as carriage return and line feed, tabs, the moves and
erases a live region makes (CSI A B C D G H J K), and wrapping at the width.

- **Skipped:** OSC sequences, a link's underline, hiding the cursor and synchronised output.
- **An error:** anything else, such as italic, the alternate screen or scroll regions, so capture a
  full-screen view through the tool's print path, not its live session.
- **Without a width** nothing wraps. With a height and `scrollback=False` the canvas is the whole
  screen; otherwise it's every row written, the blank ones at the foot left off.

## The command line

```
termgrid.py read <file|-> --key K [--width W] [--height H] [--screen] [--theme T] [--area A] [--what W] [--out DIR] [--paper]
termgrid.py compare <frame.ansi> <drawn.ansi> [--ground HEX]   exit 1, with the first 20 cells that differ, or the sizes
termgrid.py theme <nordfox|nord|file>                          the Set Theme line for look.tape
```

`read` turns a build's captured output into a frame and a preview, and `compare` holds one frame to
another: between them, a frame test for any language (`references/golden-frames.md`).
