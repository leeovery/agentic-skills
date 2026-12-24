# Terminal frames in Paper

How looks drawn by termgrid (`references/generator.md`) get into Paper, are laid side by side to be
picked, and are kept there.

Load the Paper MCP guide once per session first: `get_guide({topic: "paper-mcp-instructions"})`. Its
advice on design briefs, moods, palettes and writing in small pieces doesn't apply here: the palette
is the terminal's theme and the tool's accent, and the HTML is copied whole, a chunk at a time.

## What termgrid writes for Paper

- **`python3 round1.py --paper`** writes `paper/<key>/` for each frame: `titlebar.html`, the chunks
  `01.html` and on (up to eight rows and 16 KB each, as one write takes only so much), and `rows.txt`,
  the structure `get_tree_summary` should show. `preview.html` draws the same chunks.
- **`python3 round1.py <page id> <file id>`** writes those and `jobs/`: `job_a.txt` and on, two frames each,
  their `expected_*.txt`, and `BRIEF.md`, the drawing brief for an agent. A round in two terminal
  themes gets a brief for each. `termgrid.py read` takes `--paper` or the same two ids, to draw a build's
  output.
- **`termgrid.py rows <paper/<key> dir>`** prints the expected structure from the chunks.
- **`scripts/check_text.py`** checks a drawn frame's text against its chunks. Copy it beside the round
  script.

Nobody writes this HTML by hand. A cell is 9 × 20 px, JetBrains Mono at 15px on a 20px line, and an
artboard is `cols × 9 + 48` wide and `rows × 20 + 66` tall: a title bar, then a `Terminal` frame that
holds the chunks.

## Files and pages

- **One file per area of the tool** (`<Tool> · <area>`), or one per tool while it's small. The FINAL
  page comes first, then the rounds, newest first.
- **A round is a new page,** `round N · what it tests`. Once the area is signed off, its rounds are
  renamed `superseded · round N · …`.
- **A row of artboards is one look, a column one screen.** Each artboard is numbered `<area> · N · what
  it shows`, left to right, then down, as `Round` names them.
- **A READ ME artboard** sits at the page's top left: what the round tests, each look's idea in a
  sentence, what to compare, and every mark with its meaning. Draw it from the round script, first:
  `r.add('readme', canvas, '', name='READ ME')`. It's also the round's first test of its glyphs in Paper.
- **FINAL pages are drawn only from the generator,** never edited by hand: `FINAL · <area> · signed off
  <date>`. To change one, change the generator, regenerate, redraw the frame or replace its changed
  rows, check it, export it, then change the spec.
- **Keep the round's record beside its script:** the file id, the page ids, and which frames are signed
  off.

## Drawing a round

1. Judge and sweep the frames first (`references/generator.md`).
2. Make the file (`create_file`, keeping its id), get its page ids (`get_basic_info`), and name the
   page (`update_pages`).
3. Run the round script with the page id and file id.
4. Follow `jobs/BRIEF.md` yourself for a handful of frames. For more, give agents the brief and a job
   letter each: two frames an agent, in parallel, copying chunks verbatim, stopping on a denied call.
   In a new file, draw one frame first and check it at scale 2 before the rest.
5. Check every frame (below).
6. Give the person the page's link (`https://app.paper.design/file/<file id>/<page id>`), what to
   compare, and your recommendation.

**Every call names its file.** Paper's hosted server has no open file, and nothing needs to be open in
the app to draw, screenshot or export.

**A write that errors or disconnects may still have landed.** Look with `get_children` before writing
it again, or the chunk is there twice.

## Checking a frame

Every drawn frame is checked before it's shown or exported:

1. **Its structure:** `get_tree_summary` against `rows.txt`. Replace a row that differs from the chunk
   file, with `write_html` mode `replace` on the row's node, giving the row the chunk wrapper's font,
   which a row written alone loses. Hand an agent row node ids, never positions.
2. **Its text,** as a mistyped character passes the first check. Save `get_tree_summary`'s result at
   depth 6 exactly as returned (agents retype it unless told not to), then `python3 check_text.py
   <frame> <file>`. A summary is cut past about 46,000 characters, so take a tall frame a chunk at a
   time.
3. **By eye,** with a screenshot of the `Terminal` node, bars and marks at scale 2. Wide glyphs mean
   the file's fonts hadn't loaded: take it again, and if they stay wide, open the file in Paper and
   draw again. A screenshot that times out means the node is too big, so take a chunk instead.

## Signing off and exporting

Rename the round's page `FINAL · …`, or redraw it on one, export each frame at 1x and 2x, point the
spec at the file, page and frames, and copy the round's `frames/` in as the golden frames.

- **Export at most three frames a call.** Each comes back as a link that works for 24 hours: fetch it
  at once (`curl -fsSL -o <stem>.png <link>`).
- **Commit the exports before anyone builds from them,** in the repo's reference folder, as agents
  that build and review have no Paper to look in. They're read for layout, structure and which colour
  role goes where, never for exact pixels or hex values: the golden frames and the spec hold those.

## Where Paper differs from a terminal

- **Glyphs draw shorter than their row,** so whatever fills a cell is drawn as its background: full
  blocks, part-filled bars, half blocks. The `.txt` and `.ansi` keep the glyphs. A lone mark that must
  read as thick as a terminal draws it, such as `┃`, can be drawn as a stripe: pass `stripes='┃'` to
  `Round`.
- **Glyphs outside Latin may come from a wider fallback font,** so each sits in a clipped cell of fixed
  width with a background, which is what makes Paper keep the width.
- **Braille draws as faint stipple,** far weaker than a terminal shows it. Judge a braille chart in a
  terminal, or draw the look's charts as block columns.
- **Shades** (`░ ▒ ▓`) draw a little short of the row. Where a track must read as solid, draw it as a
  ground colour.
- **Bold box drawing** can draw no heavier than light: use the heavy glyphs (`━ ┃`) where weight
  matters.
- **Ligatures** join some runs: `:::` reads loosely spaced. The cells are right.

## Limits

- **When Paper warns a file is too large,** stop writing to it at once. It becomes an archive, and its
  area moves to a new file, `<Tool> · <area> 2`, starting with its FINAL page redrawn.
- **`get_children` and `get_basic_info` list at most 100 artboards.** On a bigger page, find a frame by
  its title bar's text with `find_nodes`, then its artboard with `get_node_info`.
- **A READ ME that grows when redrawn overlaps the row under it:** run the round script again and move
  the artboards below to their new job lines.
