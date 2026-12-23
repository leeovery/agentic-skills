# The terminal-UI spec

The spec is where a terminal design is settled and what the build works from. It goes where the
project keeps its specs; `design/terminal-ui.md` is the default when it has no such place. Copy it
from `templates/design/terminal-ui.md`, whose sections are the list of what a spec settles: leave
one out only by saying so in a line.

## How it reads

- What is, in the present tense: "A step's row is the mark, two spaces, the name bold in a 14-column
  name column". Never "should" or "could", and no history, which goes in the tool's decision log.
- Concrete numbers: columns, rows, milliseconds, hex values, the order things give way in.
- Each glyph, colour and word exactly as drawn, in backticks: `✓`, `▸ work-team…`, `#5FD7AF`.
- What stays the same is said as plainly as what changes: plain output byte for byte, exit codes,
  the questions asked and the keys that answer them.

## Stage 1: before the looks

- **The screens.** Every look draws the same set, so they compare. Pick the moments that stress a
  design: the common path mid-run, a question waiting, a failure, the close, the longest names, the
  most items, the narrowest width, the shortest height. For a tool with both kinds of view, draw
  both: a run mid-flight and closed, each interactive view at rest and drilled in.
- **The sizes** to check the layout at (`references/width.md`).
- **The rules every look keeps,** so the person judges the looks on their idea alone. The template
  lists the usual ones.
- **The open questions,** each with your recommendation and why, and its answer recorded where the
  tool logs decisions. Four are always open, as each tool answers them for itself: the colour model
  (`references/colour.md`), what Ctrl-Z does and whether the mouse is on (`references/input.md`), and
  whether plain output is ASCII alone (`references/views.md`).
- **The looks.** Three or four, each named for its idea in a word (such as Tree, Rail and Receipt),
  with a sentence on what it tries. Recommend quiet chrome: colour carries state, and blocks, pills
  and shaped edges are the alternative look, as decoration competes with state for the eye.

## Stage 2: after the pick

Stage 1's sections give way to the full spec. Its opening paragraph says what the output was, where
the looks are and when they were drawn, which the person picked, and its idea in a sentence.

**Look between the frames before the build starts.** Frames show a few widths at a few moments. Walk
every view at the widths between them and through the changes between those moments (a question
closing, a period resetting, the first load landing), and settle what they leave open while it's
still a design question.
