---
name: design-terminal
description: A process and tooling for designing the terminal UI of a CLI or TUI (Go or TypeScript) in cells rather than pixels, from no design to a build held to signed-off frames. Use when designing or redesigning a terminal UI, drawing terminal screens or mock-ups in Paper, writing or updating golden frames (.txt and .ansi) a terminal build is tested against, checking a terminal layout at the widths the person works at, or setting up and recording VHS tapes, art and review screenshots for a CLI or TUI. Covers the two-stage design/terminal-ui.md spec, the termgrid generator that draws character grids for Paper, golden-frame tests, the width sweep, and the demo/ scaffold. Not for web or app screens, which design-principles and design-paper cover.
---

# Terminal design

A terminal UI is designed in Paper under the terminal's own limits, the person picks a look, and the
build is held to the signed-off frames cell for cell, then checked by eye in VHS recordings at the
widths the person works at. This skill carries that process and its tools, so a tool starts here
rather than from a copy of the last repo.

It serves both kinds of terminal view: live views, drawn in place in the terminal's normal flow (a
run's progress, a plan applying), and interactive views (a tree browser, a drill-down, a prompt).
`references/views.md` covers what differs between them.

## Ground rules

- **The terminal bounds the design.** Every frame is a grid of cells, one glyph a cell with a
  foreground, a background and a weight, as a terminal draws it. A look a terminal can't draw gets
  pushback, or the nearest version it can.
- **Product decisions go to the person:** what the tool shows, what it asks, how it behaves for them
  or the agent, and which look. One question at a time, with a recommendation. Implementation detail
  is yours.
- **Final frames come from a generator of record,** never edited by hand in Paper. A change goes
  generator, then regenerate, then redraw, then the row check, then the spec.
- **A frame that changes when nothing meant it to is a regression,** not a frame to rewrite.
- **Docs and comments describe what is.** History goes in commits and the tool's decision log.

## The process

1. **The spec, before the looks.** Write stage 1 of `design/terminal-ui.md` from
   `templates/design/terminal-ui.md`: the screens to draw, the sizes the person works at, the rules
   every look keeps, and the open product questions. Ask the person the questions, one at a time.
   `references/spec.md`.
2. **Looks in Paper.** Draw three or four looks, each on the same screens, at the spec's sizes, with
   `scripts/termgrid.py`: one round script draws every frame as a character grid and writes the HTML
   Paper takes, the `.txt` and `.ansi` frames, and a preview page. Draw them into Paper by the rules
   in `references/paper.md`; `references/generator.md` is the script's manual. The person picks one.
3. **The spec, after the pick.** Replace stage 1 with the full spec: frame, marks, live region,
   questions, failure, next steps, close, colour, width, per command, the output seam, testing,
   pictures, out of scope, known limits, build slices. `references/spec.md`, `references/colour.md`.
4. **Golden frames.** The signed-off frames become `.txt` and `.ansi` goldens. A test compares every
   cell's glyph, foreground, background and bold, lists the first 20 differences, and `-update`
   writes the frames again. `references/golden-frames.md` has the Go package and the TypeScript form.
5. **Width.** Test at every size the spec lists and at its narrowest width, with the four sweep
   checks. `references/width.md`.
6. **VHS.** Copy `templates/demo/` into the tool's `demo/`: one shared look, a fake world, art for
   the README, review screenshots for the person. `references/vhs.md` has the calibration and the
   gotchas.
7. **The review loop.** Each build slice records its tapes, judges the frames by eye at the spec's
   sizes, fixes what reads wrong, and shows the person the screenshots before review. README art is
   committed; review screenshots and milestone scaffolding are not.

## Files

| Path | What |
|---|---|
| `scripts/termgrid.py` | The generator: a canvas of cells, styles by name, HTML for Paper, `.txt` and `.ansi` frames, a reader for real ANSI output, cell comparison and the width checks |
| `scripts/example.py` | A sample screen drawn with it, end to end |
| `scripts/check_text.py` | Checks a drawn frame's text in Paper against its chunks, row by row; copy it beside the round script |
| `references/spec.md` | Writing `design/terminal-ui.md`, both stages |
| `references/views.md` | Live views and interactive views: what each needs from the design, the build and the tests |
| `references/paper.md` | The Paper rules, how files and pages are kept, and the drawing pipeline |
| `references/generator.md` | termgrid's API, command line and recipes |
| `references/golden-frames.md` | The golden-frame format and test, in Go and TypeScript |
| `references/width.md` | The sizes the spec records, fluid layout rules and the four sweep checks |
| `references/colour.md` | One accent over the terminal's colours, or themes; contrast floors |
| `references/vhs.md` | The look, calibration maths, recording, the fake world, gotchas, the review loop |
| `references/inspiration.md` | Public tools worth learning from, by job: many tasks at once, previewing and approving changes, moving around and drilling down, infrastructure TUIs |
| `templates/design/terminal-ui.md` | The two-stage spec skeleton |
| `templates/demo/` | `look.tape`, `record.sh`, `finalize.sh`, `review.sh`, `world.sh`, `README.md`, an example still and review tape |

The scripts are Python 3, standard library only, and run from the installed skill; a Python project whose linter or type checker reads `.claude/` should exclude that folder.

## Starting a tool with no terminal design

1. Read `references/spec.md` and `references/views.md`, then the tool's own design notes.
2. Copy `templates/design/terminal-ui.md` to the tool's `design/terminal-ui.md` and write stage 1.
3. Settle the open questions with the person, one at a time, and record each where the tool logs
   decisions.
4. Copy `scripts/termgrid.py` into the tool's `design/paper/`, write `design/paper/round1/round1.py`
   from `scripts/example.py`'s shape, and draw every look at the spec's sizes. Judge the `.txt`
   previews and `preview.html` before anything goes to Paper.
5. Make a Paper file named for the tool and area, draw round 1 on its own page by the pipeline in
   `references/paper.md`, one frame first, checked, then the rest.
6. Give the person the Paper link and ask them to pick, with your recommendation.

## Related

- [design-principles](../design-principles/SKILL.md): the rules for screens and pages drawn in pixels, which a terminal's cells don't follow
- [design-paper](../design-paper/SKILL.md): how a web or app design is kept in a Paper file and handed to code
