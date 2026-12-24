# The README's demos

Records the clips and stills in the project README, `art/*.webp`, by typing real commands into
<tool> built from this checkout, in a world of its own: a home folder, <a git project whose GitHub
remote is a local bare repo,> and shims for every program <tool> runs. Nothing reaches the network, a
real service, or the real home folder or its config, so it's safe to record anywhere.

The same recordings are how a change to <tool>'s output checks its own work: record the tapes it
touches, look at the frames, and fix what reads wrong before review.

```bash
demo/record.sh               # every tape: record it, then make its art
demo/record.sh tour plan     # the tapes named
demo/review.sh               # every review tape's screenshots, in demo/review/shots/
```

## What's recorded

| Tape | Art |
|---|---|
| `<name>` | `art/<name>.webp`, `.mp4`: <a clip: what it shows, start to finish> |
| `<name>` | `art/<name>.webp`, a still: <what it shows> |

`look.tape` holds the settings every tape sources. A tape whose first line is `# art: still` makes a
still; the rest make clips. Each tape sets the height its run needs at its tallest, and a still is
cropped to what its last frame drew. The art goes to `art/` at the repository's root, where the
README takes it from.

## The review tapes

`demo/review/` holds a tape per command a change can touch, each taking a `Screenshot` at every
state the run passes through: each question, each answer, a step running, the close.

| Tape | Screenshots, in `demo/review/shots/<tape>/` |
|---|---|
| `<name>` | <each state, in order> |

They make no art. <The screenshots are committed while the change that made them is under review, so
the reviewer sees what its author saw, and deleted at sign-off.> <Or, where branches aren't
squash-merged: they're attached to the review and never committed, and the art goes in the branch's
last commit.> Each run deletes its tape's old ones first.

## The world

`demo/world.sh` builds it under `/tmp/<tool>-demo`, outside the checkout, and each tape builds it
afresh, out of sight, before it shows anything, so a tape records the same thing every time. The
fixed path keeps every path <tool> prints the same on every machine and from every checkout.
`DEMO_WORLD=<dir>` moves the world, so two checkouts can record at once, but the paths in its frames
then name that directory: record the art at the default. `world.sh` empties the world first, so
it takes only a folder that holds nothing, or holds the marker file a world is built with
(`.<tool>-demo-world`), never `/`, your home or a folder holding it.

- **Modes:** <`ready`: the project with its history, ready to run; `empty`: an empty repo>.
- **Its own home:** the shell runs in `TZ=UTC` with `HOME` the world's home, named by its physical
  path (macOS keeps `/tmp` at `/private/tmp`), and the user's own config variables unset.
- **The shims on its `PATH`:**
  - `<tool>`, run from this checkout<, its version pinned, so the header shows a release>.
  - <`<program>`, answering what <tool> asks of it from canned replies after a pause, so spinners
    show. `DEMO_FAIL=1` makes it fail, for the failure tape.>
  - <`<editor>`, named in `EDITOR` where <tool> opens one: it types a change and quits.>
- <**Its own git:** the user's git variables are unset, and the remote is reached through a
  `url.insteadOf` in the world's own gitconfig. Every commit is dated, the ones <tool> makes too, so
  the hashes are the same in every recording. A `git` shim waits a moment on a fetch or push as the
  network would, and answers `git remote get-url origin` with the URL as configured.>

## The look

<The terminal it matches>: <font>, <theme>, <C> columns at <size>px, frames twice the width the
README shows them at, so a high-density screen draws them sharp. A cell is <cw> × <ch> px. The
shell reports `COLORTERM=truecolor`, as a truecolor terminal does.

## How a tape becomes art

`record.sh` deletes the tape's old frames, runs it through vhs, and hands its frames to
`finalize.sh`:

- **The frames, not a video.** vhs writes every frame it shows to `demo/out/<name>/`, as the
  terminal drew it. A video's compression shifts every pixel a little from frame to frame, which an
  animated WebP then stores whole; from the frames themselves it stores only what changed,
  losslessly.
- **The art.** For a clip, an animated WebP, which GitHub shows inline, at the frames' 30 a second,
  and an H.264 MP4 of the same frames; for a still, a lossless WebP of the last frame. Each frame is
  set in a margin of the theme's background.
- **The crop.** A still's screen is as tall as its run's tallest moment, so its last frame can end
  in empty rows. `finalize.sh` cuts them, leaving under the last row drawn the margin above the
  first. Clips keep their full height.

`demo/out/`, the frames, is remade each time and never committed.

## Setting up

vhs 2.0 or later, ffmpeg, the webp tools (`cwebp`, `img2webp`) and the JetBrains Mono font. Record
through `record.sh`, not with vhs alone, which can keep an old recording's frames without a word.
