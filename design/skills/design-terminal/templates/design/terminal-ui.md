# <tool> terminal UI design

<!--
Two stages. Write "Before the looks" first, draw the looks, and ask the person to pick. Once they
have, replace it with "The design", keeping the opening paragraph's record of the looks and the pick.
Delete each comment like this one as its section is written. references/spec.md in the
design-terminal skill says how the spec reads.
-->

<What the output is today, in a sentence or two.> <Why it gets a designed look.> <Once picked:
N looks were drawn on <date>, <where they are>: <Look>, <Look>, <Look>, each on the same screens. <Name> picked **<Look>** on <date>: <its idea in a sentence>. This doc settles that look and
how it's built.>

## Before the looks

**Scope.** <Which output changes: the interactive terminal alone.> <What stays byte for byte: plain
output, machine output, exit codes, the questions asked and the keys that answer them, wording but
where a row needs it.>

**The sizes.** The terminals, panes and devices the tool is used in, or 80 × 24, 120 × 40 and 200 × 50
where none is recorded. The layout fills whatever it gets; these are where it's checked:

| Size | Where |
|---|---|
| <C × R> | <a desktop pane, a laptop, a phone upright> |
| <40 columns> | <the narrowest layout, at the height the view needs> |

**The screens.** Every look draws these, at <a narrow, a middle and a wide size from the list>:

| Screen | What it shows | Sample data | Sizes |
|---|---|---|---|
| <key> | <the moment: a run mid-flight, a step running, a question waiting> | <the data it's drawn over> | <the sizes it's drawn at> |
| <key> | <a failure and what follows it> | | |
| <key> | <the close> | | |
| <key> | <an interactive view at rest, then drilled in; a printed list> | | |
| <key> | <the longest names, the most items> | | |
| <key> | <the narrowest width, the shortest height> | | |

**The rules every look keeps.**
- <A one-space margin on every line.>
- <Statuses in the terminal's own colours; one accent, <hex>, standing in until the look is picked;
  `NO_COLOR` honoured.>
- <Meaning never rests on colour alone: every state has its own mark.>
- <Every command to copy on a line of its own, never cut or wrapped.>
- <Nothing cut that can't be scrolled to; what's out of view is said.>
- <Works at every size listed above, the narrowest included, and between them.>
- <Glyphs: box drawing, blocks and shapes, no emoji.>
- <Plain output unchanged.>

**Open questions for <name>.** Asked one at a time; each answer recorded in the decision log.
1. <Question.> Recommended: <answer>, because <why>.

Taken as the default: <one accent, or themes for a tool that owns its screen>; Ctrl-Z <left alone in a
run, caught in prompts and full-screen views>; the mouse off; plain output UTF-8. <Any the tool gives a
reason to change is a question above.>

**The looks.**
- **<Look>:** <its idea in a sentence>.
- **<Look>:** <its idea in a sentence>.
- **<Look>:** <its idea in a sentence>.

Drawn by `design/rounds/round1/round1.py`<, into the design tool's file "<file>", page "<page>">.

## The design

<!-- After the pick. Each section settled before the build starts; a section that doesn't apply says
so in a line. -->

**Scope.** <What changes, what stays byte for byte, and what goes to stdout and to stderr.>

**The frame.** <The margin. The header line: left, right, and what gives way first short of room.
The layout's width range, and its width when the terminal gives none.>

**The marks.**

| Mark | Colour | Meaning |
|---|---|---|
| `<mark>` | <accent, green, dim> | <what it says> |

**Rows.** <A row's columns and their widths. How children hang. How a block's columns are fixed so
rows streamed in one at a time still line up.>

**The live region.** <What redraws in place and what settles. The redraw: up the region's height,
erase below, draw again. Its height limit. Around an editor or a subprocess. Narrow, short or dumb
terminals.> <Or: none; every line settles as it's written.>

**Progress.** <Spinner glyphs and frame rate. Bars. Running text. What a finished step leaves behind.
A step's time, without its wait for an answer. What else moves, and when it stops.>

**Questions.** <Layout, key hints, the default key, single keypress or typed line, what an answer
leaves behind, cancel.>

**Interactive views.** <Each view: what it lists, the chosen row's mark and band, drilling in and
out, the key line and `?` help, a key that can't act now (drawn faint, say), filtering, what's out of
view, empty and loading states.>

**Printed output.** <Each list, status or table: its columns, its empty state, and whether it pages.>

**The terminal.** <Ctrl-Z: left alone, or caught and redrawn. The mouse: off, or what a click does.
Whether the background is asked for or painted. What every exit puts back.>

**Failure.** <How a failed step reads. Captured output under it. Unwinding. What the close claims
after a failure.>

**Next.** <Remedies collected after the run: a lead line, then the command alone on its line in the
accent, copyable.>

**The close.** <How every run ends: the end line, a tally, the elapsed time. Which endings print
nothing more.>

**Colour.** <The model: one accent over the terminal's colours, or themes. The accent at each colour
depth, and on a dark and a light background. Bold for names, faint for metadata. `NO_COLOR`.>

**Width and height.** <Each part's least, natural and most. What wraps, what's cut and from which end,
each number's bound. The order parts give way in, across and down. Control characters in shown text
made harmless.>

**Per command:**
- **<command>:** <its start, steps or views, questions and end, in the look's terms.>

**The output interface.** <What the program draws through: the events or calls it takes, what each
carries, and what goes.>

**Testing:**
- **The renderer:** <pure functions from rows to lines, at widths <60, 80, 100>, colour off; exact
  escape codes for each element with colour on.>
- **The live region:** <its exact writes: the cursor-up count, the erase, the redraw.>
- **Golden runs and frames:** <whole runs through a virtual terminal at <100> columns, kept as
  `testdata/frames/<name>.txt` and `.ansi`, every cell compared; <command> writes them again.>
- **The sweep:** <every view at every size listed above, and a full grid for one of each kind.>
- **Plain:** <its goldens unchanged, passing untouched.>

**Pictures.** <The world the tapes record in: where it's built, what's in it, the shims. The tapes, each a clip or a
still, and what it shows. The review tapes. The look: <font>, <theme>, <C> columns at
<size>px. Art in `art/`, at twice the README's 840 px.>

**Out of scope:** <an ASCII fallback for terminals without Unicode, colour settings, a `--no-color`
flag (`NO_COLOR` covers it), rewording beyond what the rows need.>

## Known limits

- **<A terminal narrowed mid-run, a program that asks on the terminal mid-step>** <what happens, and
  why it's left so.>

## Build

<The slices, in order, each writing its golden frames and checked by eye before review.>

Replacing an existing look:

1. **The data.** <The program hands the output interface everything the new look draws; the old look
   still draws from it; plain stays byte for byte.>
2. **The recordings** <of today's look, beside 1, so every later slice can check itself against them.>
3. **The renderer,** <built beside the old one, not yet wired in: colour, width, every element, the
   live region or the views, the golden-frame harness.>
4. **The switch,** <one slice per command or view, each writing its golden frames and recording its
   tapes, checked by eye before review; the last deletes the old look and puts the art in the
   README.>
