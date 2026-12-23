# VHS: art, review screenshots, and the look

[vhs](https://github.com/charmbracelet/vhs) types real commands into a real terminal and records it.
A tool uses it two ways: art for its README, committed, and review screenshots of every state a
change touches, never committed. Copy `templates/demo/` into the tool's `demo/` to start.

Two ways to record, by what the tool does:

- **A fake world** (`world.sh`, below): the real binary, typed into a world that reaches nothing
  real. Right for a CLI that runs in the flow, prompts included.
- **A capture tool** (`references/views.md`): the real view built in-process with every seam faked,
  nothing run of the real binary, so it records beside a live copy of the tool. Right for a
  full-screen tool, and the only safe way for a tool that changes the machine it runs on. Its
  scenarios make clips and its fixtures stills, and tapes at Paper's cell size calibrate to the
  Paper frames.

Worth reaching for where a recording calls for it:
- **One clip across two terminals** (a boot in one, the rest in another): two tapes marked
  `# art: part of <clip>`, joined with a short crossfade.
- **Keys pressed once the screen shows the words they answer,** never at a time.
- **Noise thinned:** frames that repaint the whole window (a decode) kept one in N.
- **The clip as an APNG** (apngasm), for the gotcha below.
- **The docs' stills as fixtures with goldens,** their tapes written by the capture tool.
- **The art only in a branch's last commit,** so a re-record's megabytes never reach history twice.

## Setting up

```bash
brew install vhs ffmpeg webp        # vhs 0.12 or later; it brings ttyd
ls ~/Library/Fonts /Library/Fonts | grep JetBrainsMono-Regular
```

## The scaffold

| File | What |
|---|---|
| `demo/look.tape` | The look every tape sources first: font, theme, size, pacing |
| `demo/<name>.tape` | A README tape: builds the world out of sight, types the command, waits on its output. A first line `# art: still` makes a still, else a clip |
| `demo/record.sh [names]` | Records the tapes named, or all, and makes their art in `art/` |
| `demo/finalize.sh [--still] <names>` | Turns a tape's recorded frames into art: a lossless WebP still, or an animated WebP and an MP4 |
| `demo/review/<name>.tape` | A review tape: a `Screenshot` at every state the change passes through |
| `demo/review.sh [names]` | Records the review tapes into `demo/out/review/<name>/` |
| `demo/world.sh <mode>` | Builds the fake world a tape records in |
| `demo/README.md` | What's recorded, the world, the look, and the gotchas |
| `demo/.gitignore` | `out/`: frames, worlds and review screenshots are remade each time |

## The look

The person's own terminal: its font and theme (the template's `look.tape` sets JetBrains Mono and
Nordfox as Ghostty draws it; change them to match), the cursor the background's colour so stills
show no block, `LetterSpacing 0`, `LineHeight 1`, `CursorBlink false`,
30 frames a second, typing at 45ms, the world's prompt `❯` as `WaitPattern`. A themed tool draws in
its own default theme with the terminal's theme set to match. `termgrid.py theme nordfox` prints
the `Set Theme` line, so the tapes and the Paper frames share the same colours.

Every tape sources `look.tape` first, then sets its own `Height` (and `Width`, where it differs) for
what it shows: a still as tall as its run's tallest moment, a clip its whole run. Heights are even,
as the MP4 encoder needs.

## Calibration

A terminal of C columns and R rows needs, for vhs's ttyd and xterm.js:

```
Width  ≥ C × cw + 25 + 2 × Padding
Height ≥ R × ch + 10 + 2 × Padding  (+ WindowBarSize with a window bar)
```

ttyd and xterm keep 25 px of the width (padding and a scrollbar) and 10 px of the height. A pixel
short of either gives a column or a row fewer and the output wraps, so add a few pixels to spare.
The cell, measured, for JetBrains Mono:

| FontSize | Cell (cw × ch) | Use | Settings in use |
|---|---|---|---|
| 15 | 9 × 20 | Matches Paper's cell: tapes to compare with the frames | `Width C×9+65`, `Height R×20+72`, `Padding 16`, `WindowBar Colorful`, `WindowBarSize 30` |
| 17 | 10 × 22 | Art for a 160-column dashboard | `Width C×10+60`, `Height R×22+44`, `Padding 16` |
| 28 | 16 × 37 | Art for a 100-column CLI, twice the README's 840 px | `Width C×16+72`, `Height R×37+64`, `Padding 16` |

For another size, take cw as 0.6 × FontSize rounded down and ch as 1.32 × FontSize rounded, then
check: run a tape that prints a ruler C columns wide on R rows and look that nothing wraps or
scrolls.

**The scale.** vhs captures xterm's canvas, which holds the cells alone, and fits it to the whole
terminal, padding included, so the grid comes out scaled by k = (R × ch + 10) / (R × ch): 1.35% at
37 rows of 20 px, cells of 9.12 × 20.27 px. No setting undoes it. Width to spare keeps the fit to
the height, so the grid sits centred.

**Art's width.** The README shows a frame at 840 px; art is recorded at twice that, so a
high-density screen draws it sharp: 100 columns at 28px are 1600 px, and finalize.sh's 40 px margin
makes 1680, twice 840. A wider tool takes a smaller font to land on the same width.

## Recording art

`record.sh` deletes the tape's old frames, runs vhs with a `TMPDIR` inside `demo/out/`, and hands the
frames to `finalize.sh`:

- **From the frames, not a video.** vhs writes every frame to `demo/out/<name>/` as the terminal
  drew it, a text layer and a cursor layer. A video's compression shifts every pixel a little from
  frame to frame, which an animated WebP then stores whole; from the frames it stores only what
  changed, losslessly.
- **A clip:** an animated WebP (GitHub shows it inline) at 30 frames a second, and an H.264 MP4 of
  the same frames. **A still:** a lossless WebP of the last frame.
- **A margin** of the theme's background round every frame, read from the screen's corner pixel.
- **A still's crop:** its screen is as tall as the run's tallest moment, so its last frame can end
  in empty rows. finalize.sh finds the first and last rows holding a pixel unlike the margin,
  reading every pixel, and cuts below the last, leaving under it the margin above the first.
- **The art goes to `art/`** at the repository's root, committed with the change it shows, so the
  diff shows what a recording changed.

## Review screenshots

A review tape catches every state a change passes through: each question at each step, each answer,
the close, at the sizes the change touches. It records into `demo/out/review/<tape>/`, deleted first,
never committed. `Sleep 500ms` before each `Screenshot` and `1s` after it (a screenshot is the next
frame vhs captures).

## The fake world

`world.sh` builds, out of sight at the start of every tape, a world the tool runs in that reaches
nothing real, so a tape records the same thing every time on any machine:

- **A fixed path outside the checkout** (`/tmp/<tool>-demo`), named by its physical path (macOS keeps
  `/tmp` at `/private/tmp`), so every path the tool prints is the same everywhere. `DEMO_WORLD`
  moves it, for two checkouts recording at once. `world.sh` empties it first, so it takes only a
  folder that holds nothing, or holds its marker file (`.<tool>-demo-world`, written as the world is
  built), never `/`, your home or a folder holding it. A file such as `profile.sh` is no sign of a
  world: plenty of folders hold one, and a check on it would empty them.
- **A home of its own** (`HOME`), with the project in it, so paths read `~/projects/<project>`.
- **Git of its own:** `GIT_CONFIG_GLOBAL` names the world's gitconfig (a user, no signing, `main`),
  `GIT_CONFIG_NOSYSTEM=1`, the user's own `GIT_*` and `XDG_CONFIG_HOME` unset. A remote the tool
  takes for GitHub is a local bare repo, reached through `url.<path>.insteadOf`.
- **Dated commits:** every commit and tag is made with `GIT_AUTHOR_DATE` and `GIT_COMMITTER_DATE`
  set, and the profile sets them for commits the tool makes, so every hash is the same in every
  recording.
- **Shims on `PATH`:** the tool, built from the checkout with a pinned version so the header shows a
  release; a fake for each external program it runs (an AI command, `gh`, a cloud CLI, an IaC
  engine), answering from canned replies chosen by what it's asked, after a short sleep so spinners
  show; `git`, the real one, sleeping a moment on a fetch or push as the network would. An
  environment switch makes a fake fail, for a failure tape.
- **`profile.sh`**, which a tape sources: the world's `HOME`, `PATH` and git, `TZ=UTC`,
  `COLORTERM=truecolor` as a truecolor terminal reports, `NO_COLOR` and the tool's own switches unset, a bare
  `❯ ` prompt, `cd` into the project, `clear`.
- **Modes,** one per starting state the tapes need: `world.sh release`, `world.sh empty`.

A tool with a capture tool (`references/views.md`) records fixtures and scenarios through it instead,
with no world: `--fixture <name>` for a still, `--scenario <name>` for a clip played in real time.

## Gotchas

- **Safari, iOS and Quick Look play a long animated WebP slowly.** Apple's ImageIO decodes each
  frame of one from the first frame on, so a frame's cost grows with its place: a 36 s clip has
  taken 141 s to play, a 34 s one 65 s. Chrome and Firefox are fine. An APNG made with
  apngasm plays at pace everywhere; give it a default image (`-s`), or a viewer that doesn't
  animate shows its first frame.

- **The sandbox.** vhs drives a headless browser that connects to ttyd over loopback, which an
  agent's sandbox refuses (`could not open ttyd: ... ERR_CONNECTION_REFUSED`). Run `record.sh` and
  `review.sh` with the sandbox off. Everything else, the tests included, runs sandboxed.
- **Settings come first.** A `Set` after any other command is ignored, without a word.
  `LetterSpacing` takes no negative value.
- **Quoted paths.** A path with a `/` in a tape must be quoted, or the tape doesn't parse:
  `Screenshot "demo/out/review/plan/01.png"`.
- **Silent failures.** vhs can run a tape, report nothing wrong, and write nothing, leaving the last
  recording to be judged as new. Delete the output first and check frames exist after: `record.sh`
  and `review.sh` do both.
- **`TMPDIR` on another volume.** vhs records into a directory under `$TMPDIR`, then moves it to the
  tape's `Output`; across volumes the move fails without a word. `record.sh` gives vhs a `TMPDIR`
  in `demo/out/`.
- **A screenshot is the next frame.** On a tall screen the capture lags the terminal, so it can land
  after the key typed next: wait a second after each `Screenshot`.
- **`Wait+Screen` reads the top.** It matches the first screenful of output, not what shows once it
  has scrolled: a tape that waits on the screen is tall enough for its whole run. `Wait`, which
  looks for the prompt on the cursor's line, isn't affected.
- **`no frames`.** A tape that shows nothing fails so: `Show` before a `Screenshot`, with a sleep
  either side.
- **End on proof.** Each tape ends on a `Wait+Screen` for a line only its run's real path prints, so
  a fake answering wrongly or the tool failing early fails the recording rather than leaving a still
  that looks right.

## The review loop

1. A slice that changes what the tool draws records its README tapes and its review tapes.
2. Look at every frame at the sizes the slice touches, narrow and wide, as the person would:
   alignment, cuts, wraps, colour, what moved. Fix what reads wrong and record again.
3. Show the person the screenshots before the PR goes for review: the paths to `demo/out/review/<tape>/` or
   the images themselves, with a line on what each shows.
4. Commit the art in `art/`. Review screenshots, `demo/out/`, and tapes made only for a milestone are
   never committed; a milestone's scaffolding is cleared when it's signed off.
