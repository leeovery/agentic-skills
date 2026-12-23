# termgrid, the frame generator

`scripts/termgrid.py` draws terminal screens as grids of cells and writes each as a golden frame
(`.txt` and `.ansi`) and on a preview page. It reads a real build's ANSI output into the same grid,
compares two grids cell for cell, and runs the width checks. `scripts/example.py` is a complete round
of one frame.

## Where it lives in a tool

Copy `termgrid.py` beside the round scripts and commit both, so any round redraws from the repo
alone:

```
design/
  rounds/
    .gitignore             the outputs: frames/, paper/, jobs/, preview.html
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
- **A Theme** is the terminal: background, foreground and sixteen colours. `tg.NORDFOX` and `tg.NORD`
  are built in, and `tg.Theme.from_vhs(line)` reads any vhs `Set Theme` line. Draw a one-accent tool
  in the person's own terminal theme. Faint draws halfway from the ink to its ground.
- **A Canvas** is W × H cells, each `(glyph, Pen)`. A wide glyph takes two cells, the second `''`. Its
  `styles` map names to pens, so a frame says what the tool's code says: `'accent'`, `'text.muted'`.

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
| `put(x, y, text, style)` | Writes text from column x; returns the column after it. Past the right edge is an error unless `clip=True` |
| `run(x, y, [(text, style), …])` | Writes parts left to right |
| `right(x_end, y, parts)` | Writes parts so they end at `x_end` |
| `markup(x, y, '{style\|text} plain')` | Writes markup |
| `line(y, s, left=0, right=None)` | Writes a row of markup; one `»` pushes what follows to end at `right` |
| `fill(x, y, w, h, style, glyph=' ')` | Fills a block |
| `band(y, bg, x0, x1)` | Paints a row's ground, glyphs and inks kept |
| `hline`, `vline`, `box(kind='light'\|'heavy'\|'round'\|'double')` | Rules and boxes |
| `bar(x, y, width, fraction, style, track, track_style, glyph=None)` | A bar in eighths of a cell; with `glyph='━', track='─'`, a line bar in whole cells |
| `cell(x, y)`, `text(y)` | Reads a cell, a row's text |
| `txt()`, `ansi()` | The golden frame's two files |

`tg.cut(text, n)` and `tg.cut_left(text, n)` cut to n cells with an ellipsis at the end or the start,
`tg.width_of(text)` counts cells, and `tg.contrast(a, b)` gives the WCAG ratio of two hex colours.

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

Draw every frame from functions of the world and the width, so one change reaches every size. Keep
the world (names, numbers, times) in one place, invented and consistent: sums agree, and every frame
tells the same time.

## A round

```python
SIZES = ((80, 24), (120, 40), (200, 50))   # from the spec's sizes
r = tg.Round(os.path.dirname(os.path.abspath(__file__)), area='plan', theme=tg.NORDFOX)
r.add('readme', readme_canvas, '', name='READ ME')
for row, look in enumerate(LOOKS, 1):
    for w, h in SIZES:
        r.add(f'{look.key}-{w}x{h}', look.draw(w, h), f'{look.name} · {w}×{h} · a plan in flight', row=row)
r.write(sys.argv[1:])
```

Frames are numbered `area · N`, along each `row` and then down, so the person can say "plan 3";
`name=` gives a frame a name instead, such as `'1B · a live block'` for alternatives picked by label.
A frame can take a theme of its own, `r.add(..., theme=DAYFOX)`, to show a look on a dark and a light
terminal.

`python3 round1.py` writes, beside the script, `frames/<key>.txt` and `.ansi`, `preview.html` with
every frame on it, and `paper/`, the same frames for the design tool (`references/paper.md`); a
project without one ignores that folder.

**Judge the round before anyone sees it:** read the `.txt` files (every row its width, columns lined
up, nothing cut that the spec shows whole), then look at the preview page. To see it without a
browser window, in any headless Chromium (here on macOS):

```bash
"/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" --headless=new \
  --screenshot=preview.png --window-size=1200,4000 --virtual-time-budget=10000 file://$PWD/preview.html
```

The time budget lets the font load, or the text can come out blank. `cat frames/<key>.ansi` in a
terminal of the frame's size shows it as the build would.

## Checking a frame

```python
breaks = tg.sweep(c, names=['work-team-plan', 'network'], view=(2, 22),
                  out_of_view=r'▼ \d+ more', draws=lambda rows: any('●' in r for r in rows))
```

`sweep` returns the rules the frame breaks, the first four of `references/width.md`, as `(rule, what
shows it)`. A layout that stops widening passes its most width as `most=100`. Run it on every frame
at every size.

`tg.compare(frame, drawn)` lists the cells two canvases differ in, and `tg.describe(name, diffs)`
says the first 20. It compares everything `references/golden-frames.md` asks but links, which
`read_ansi` skips.

## Starting from the build

```python
c = tg.read_ansi(open('captures/plan-120x30.ansi').read(), width=120, height=30, scrollback=False)
c.put(2, 10, 'redrawn row…', 'dim')       # change only what the round changes
```

`read_ansi(text, width=None, height=None, scrollback=True)` applies output as a terminal that size
would: SGR (bold, faint, reverse, the 16, 256 and 24-bit colours), newlines as carriage return and
line feed, tabs, the moves and erases a live region makes (CSI A B C D G H J K), and wrapping at the
width. OSC sequences, hiding the cursor and synchronised output are skipped. Anything else (italic,
underline, the alternate screen, scroll regions) is an error, so capture a full-screen view through
the tool's print path, not its live session. With no width nothing wraps. Without a height, blank
rows at the foot are dropped, so pass the canvas's width and height to compare a frame read back.
With `scrollback=False` the canvas is the screen alone.

## The command line

```
termgrid.py read <file|-> --key K [--width W] [--height H] [--screen] [--theme T] [--area A] [--what W] [--out DIR]
termgrid.py compare <frame.ansi> <drawn.ansi>      exit 1 and the first 20 cells where they differ
termgrid.py theme <nordfox|nord|file>              the Set Theme line for look.tape
```

`read` turns a build's captured output into a frame and a preview. `compare` holds a build to a
signed-off frame before the tool has a frame test of its own.
