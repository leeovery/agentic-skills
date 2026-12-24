# VHS: art and review screenshots

[vhs](https://github.com/charmbracelet/vhs) types real commands into a real terminal and records it.
A tool uses it for two things: art for its README, which is kept, and screenshots of every state a
change touches, which are kept only while the change is reviewed.

Copy `templates/demo/` into the tool's `demo/` and fill in its placeholders. Its README says what each
script does, how the world the tapes record in is built, and how a tape's frames become art.

```bash
brew install vhs ffmpeg webp                                    # macOS
ls ~/Library/Fonts /Library/Fonts | grep JetBrainsMono-Regular
sudo apt install vhs ffmpeg webp                                # Debian and Ubuntu
fc-list | grep JetBrainsMono-Regular
```

On Linux vhs comes from Charm's own package repository, and Fedora's webp is `libwebp-tools`. It has to
be vhs 2.0 or later: older ones record through a browser, which an agent's sandbox may refuse, and can
miss a screenshot or take it late.

## What a tape runs

- **The real binary in a world of its own** (`world.sh`), for a CLI that draws in the flow, prompts
  included. The world is a sandbox, with its own home, config and shims, so nothing real is reached.
- **The capture tool** (`references/views.md`), for a full-screen tool, and for any tool that changes
  the machine it runs on. A still records a fixture; a clip records a **scenario**, a fixture's data
  with timed cues, played in real time.
- **A live view held mid-run,** for a still: the world's shim answers the tool's command with the
  capture tool's fixture, which draws its moment and stays there. The tape ends on a `Wait+Screen` for
  its words, with no `Wait` for a prompt after it.

## The look and the size

`look.tape` holds the look every tape sources first: the person's own terminal theme and font, or a
themed tool's default theme with the terminal's set to match. `termgrid.py theme nordfox` prints the
`Set Theme` line, so the tapes and the frames share their colours.

A tape then sets its own `Height`, and `Width` where it differs: a still as tall as its run's tallest
moment, a clip its whole run, its sides even, as the MP4 needs. For C columns and R rows of cells
cw × ch:

```
Width  ≥ C × cw + 25 + 2 × Padding
Height ≥ R × ch + 10 + 2 × Padding  (+ WindowBarSize with a window bar)
```

A pixel short of either costs a column or a row, and the output wraps, so leave a few to spare. In
JetBrains Mono, with `Padding 16`:

| FontSize | Cell | Use | Settings |
|---|---|---|---|
| 15 | 9 × 20 | The preview page's cell, for tapes to set beside the frames | `Width C×9+65`, `Height R×20+72`, `WindowBar Colorful`, `WindowBarSize 30` |
| 17 | 10 × 22 | Art for a 160-column dashboard | `Width C×10+60`, `Height R×22+44` |
| 28 | 16 × 37 | Art for a 100-column CLI | `Width C×16+72`, `Height R×37+64` |

Measure any other size by running `stty size` in a tape of known pixels. Art is recorded at twice the
width the README shows it at, so a high-density screen draws it sharp: 100 columns at 28px come to
1680 px with their margin, for a README's 840.

## Writing a tape

- **`Set` comes before any other command,** or it's ignored. Only `TypingSpeed` can change later.
- **Quote every path.** An absolute one doesn't parse without.
- **Press a key once the screen shows the words it answers** (`Wait+Screen`), never after a guessed
  sleep, and leave 200 ms after `Escape`, or the next key reads as part of it.
- **End on a line only the run's real path prints,** so a fake answering wrongly, or the tool failing
  early, fails the recording rather than leaving a still that looks right.
- **`Show` before a `Screenshot`,** or a tape with nothing shown fails with `no frames`.

**Hold the tapes in a test** where a capture tool plays them: parse each tape, play its keys on a
virtual clock at its own size, and check what the screen shows as each still or clip needs it. No
checkpoint sits within a quarter second of a change, as a recording's keys land a little late.

**In a clip of a tool driven by keys,** the capture tool draws the last few pressed at the screen's foot,
for a second or so, never moving the tool's own rows.

## Review tapes

`demo/review/` holds a tape for each command, with a `Screenshot` at every state it passes through:
each question as asked and as answered, a step running, a failure, the close, at a narrow and a wide
size from the spec, and plain mode at a terminal. Answer questions with keys, never a `--yes`
flag, which skips the very states to look at. Where the tool opens an editor, the world has a fake
one that types a change and quits.

**The screenshots are committed while the work is under review,** so the reviewer opens the frame its
author saw, and deleted at sign-off with any tape made only for that work. The art stays.

**On a branch that isn't squash-merged,** all that's re-recorded or deleted stays in history. There, the
screenshots are attached to the review instead, and the art goes in the last commit alone.

For each slice that changes what the tool draws: record its tapes, look at every frame for
alignment, cuts, wraps, colour and what moved, fix what reads wrong, and record again before review.
