---
name: design-terminal
description: A process and tooling for designing the terminal UI of a CLI or TUI in cells rather than pixels, from no design to a build held to signed-off frames. Use when designing or redesigning a terminal UI, from a printed list or a run's progress to a full-screen view, drawing terminal screens or mock-ups, writing or updating golden frames (.txt and .ansi) a terminal build is tested against, checking a terminal layout across widths and heights, or setting up and recording VHS tapes, art and review screenshots for a CLI or TUI. Covers the two-stage spec, the termgrid generator that draws every look as a grid of cells, picking a look from its preview page or in Paper, golden-frame tests, the size sweep, and the demo scaffold. Not for web or app screens, which design-principles and design-paper cover.
---

# Terminal design

A terminal UI is designed as a grid of cells, under the terminal's own limits. A generator draws
each look, the person picks one, and the build is held to its frames cell for cell. That needs no
design tool: a project that uses one lays the looks out there to be compared and picked.

There are three kinds of view, and a tool can have them all: **live views**, drawn in the terminal's
normal flow (a run's progress, a plan applying), **interactive views** (a browser, a dashboard, a
prompt), and **printed output**, written once (a list, a status, a table). The method suits any
language.

## Ground rules

- **The terminal bounds the design.** A look a terminal can't draw gets pushback, or the nearest
  version it can.
- **Product decisions go to the person:** what the tool shows, what it asks, how it behaves for
  them, and which look. One question at a time, with a recommendation. Implementation is yours.
- **Every frame comes from the generator or the build,** never edited by hand. A change goes to the
  generator, then the frames, then the design tool where there is one, then the spec.
- **The person judges the looks,** the colours and motion where the design turns on them, and the
  finished tool on their own terminal. Frames and recordings during the build are yours to check, and
  a small change that follows from what's agreed isn't shown again.
- **Bring the person a frame only when there's a decision in it.** Draw it at their pane's current
  width, as a wider one wraps into nonsense, and give the file's path and the command that prints
  it, as a chat may not show images. For the width, walk up from your own process to the first with
  a terminal (`ps -o tty=,ppid= -p <pid>`), then `stty size < /dev/<tty>`, which prints rows, then
  columns; with no terminal to find, take 80 columns.

## Fit the process to the change

- **A new look over several commands or views** takes the whole process below.
- **A tool that prints a few lines, or has one progress view,** takes a one-page spec, two looks, and
  golden frames at a narrow and a wide width in place of the sweep. It's recorded only where the
  README wants art.
- **A change inside a look already picked** regenerates the frames it alters, and stops there.

## The process

1. **Write the spec's first stage before any look:** the screens to draw, the sizes to check, the
   rules every look keeps, and the open product questions, put to the person one at a time.
2. **Draw a round:** three or four looks, each on the same screens, from one script that writes every
   frame and a preview page of them all. Read, sweep and fix them first. A tool that already has a
   renderer starts from what it draws.
3. **The person picks one,** from the preview page or in the design tool, with your recommendation,
   then its accent or theme.
4. **Write the spec's second stage:** it settles the picked look and how it's built.
5. **Build it in slices, each held to golden frames.** The picked frames are the first goldens.
6. **Sweep every view** across the spec's sizes and between them, and fix or list what breaks.
7. **Record each slice:** screenshots of every state it changes, for you and the reviewer to judge
   by eye, and the README's art.

## Open when

| Reference | When |
|---|---|
| `references/spec.md` | Writing either stage of the spec |
| `references/views.md` | Designing or building any view: which stream, what redraws, keys, paging, motion, the capture tool |
| `references/width.md` | Laying out anything, and writing the size sweep |
| `references/colour.md` | Choosing the colour model, marks and glyphs, themes, or the background |
| `references/input.md` | The tool reads keys or the mouse, asks the terminal something, handles Ctrl-Z, or has to leave the terminal as it found it |
| `references/generator.md` | Writing a round script, or reading a build's output into a frame |
| `references/golden-frames.md` | Writing the frame test, or a frame changed |
| `references/vhs.md` | Recording art or review screenshots |
| `references/paper.md` | The project uses Paper as its design tool |
| `references/known-issues.md` | Setting up recordings or frame tests, or one that differs between machines |
| `references/inspiration.md` | Designing many tasks at once, approving changes, or drilling down |

`scripts/termgrid.py` is the generator, and `scripts/example.py` a small round drawn with it. They're
Python 3, standard library only; a Python project whose linter or type checker reads `.claude/`
should exclude that folder. `templates/design/terminal-ui.md` is the spec's skeleton, and
`templates/demo/` the recording scaffold, copied into the tool's `demo/`.

## Related

- [design-principles](../design-principles/SKILL.md): the rules for screens and pages drawn in pixels, which a terminal's cells don't follow
- [design-paper](../design-paper/SKILL.md): how a web or app design is kept in a Paper file and handed to code
