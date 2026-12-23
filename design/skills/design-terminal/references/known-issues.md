# Known issues

Behaviour bound to a version, a platform or a machine that this skill's rules work around. Each entry
says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the
version in use before relying on it; drop it once it no longer holds. Paper's are in `paper.md`.

## vhs keeps the last recording's frames, and reports nothing

- **Seen:** vhs 2.0.1 on macOS, 2026-12-23; 0.12.1 has the same code
- **What happens:** vhs records frames under `$TMPDIR`, then renames that folder to the tape's `Output`
  and ignores the result. The rename fails where the output folder already holds anything, or is on
  another volume, so vhs exits 0 and the old frames stay, or none come.
- **Affects:** `record.sh` deletes a tape's frames first, gives vhs a `TMPDIR` in `demo/out`, and
  `finalize.sh` stops when there are none. A tape run by hand needs the same.
- **Fixed when:** a second run of the same tape replaces its frames.

## vhs before 2.0 records through a browser

- **Seen:** vhs 0.12 and earlier, with ttyd, 2026-06 to 2026-11
- **What happens:** an agent's sandbox refuses its loopback connection (`could not open ttyd: ...
  ERR_CONNECTION_REFUSED`). A screenshot can go unwritten with exit 0, or land after the key typed
  next. `Wait+Screen` reads the first screenful of output, not what shows once it has scrolled. The
  cells come out about 1% large.
- **Affects:** the scaffold asks for vhs 2.0 or later, and `finalize.sh`'s margin is set for its
  frames, which are wider than the older version's.
- **Fixed when:** fixed in 2.0.0, which runs the terminal itself; all of it checked on 2.0.1,
  2026-12-23. Drop this entry once nothing ships an older version.

## vhs can't fit some row counts

- **Seen:** vhs 2.0.1, 2026-12-23
- **What happens:** `Set Rows` with a few small counts (10 at FontSize 15 and the default padding)
  fails with `could not resolve a viewport`.
- **Affects:** the tapes set `Width` and `Height` in pixels rather than `Columns` and `Rows`.
- **Fixed when:** that tape records. Then set columns and rows, and drop the pixel
  arithmetic.

## Apple's viewers play a long animated WebP slowly

- **Seen:** Safari, iOS and Quick Look, version not recorded, 2026-11-18
- **What happens:** ImageIO decodes each frame from the first on, so a 36-second clip has taken 141
  seconds to play. Chrome and Firefox play it at pace.
- **Affects:** a clip longer than a few seconds can ship as an APNG, which plays at pace everywhere.
  Make it with apngasm and give it a default image (`-s`), or a viewer that doesn't animate shows
  its first frame.
- **Fixed when:** Safari plays a 30-second animated WebP in 30 seconds.

## Some glyphs draw two cells wide under a CJK locale

- **Seen:** go-runewidth 0.0.34 and charmbracelet/x/ansi 0.12.2, 2026-12-23
- **What happens:** `RUNEWIDTH_EASTASIAN=1` makes both count `▌ ─ ● …` as two cells, and a CJK locale
  does the same to go-runewidth. They read it as the program starts, so a test can't undo it.
- **Affects:** every frame with box drawing fails on such a machine. The frame tests refuse to start
  there, naming the fix (`RUNEWIDTH_EASTASIAN=0`). rivo/uniseg isn't affected.
- **Fixed when:** the width a library gives doesn't depend on the environment.

## An emoji with a variation selector has no agreed width

- **Seen:** xterm.js 6, string-width 8 and charmbracelet/x/ansi 0.12.2, 2026-12-23
- **What happens:** `⚠️` takes one cell in xterm.js and counts as two in both libraries, so the rest of
  the row sits a cell off.
- **Affects:** marks come from box drawing, blocks and shapes, never emoji.
- **Fixed when:** every terminal the tool is used in gives it the cells its library counts.

## A long TMPDIR wraps a frame

- **Seen:** macOS, whose stock `TMPDIR` is a long path under `/var/folders`, 2026-10-17
- **What happens:** a golden run that prints a command holding a temporary path passes under a short
  `TMPDIR` and wraps under the stock one, so the suite fails on the next machine or at release.
- **Affects:** test worlds sit at a fixed path, or the test's terminal is wider than the layout.
- **Fixed when:** no frame prints a path from the environment.

## A frame that spans a clock change differs by time zone

- **Seen:** 2026-10-11, tests run under `TZ`
- **What happens:** frames whose world covers days or weeks pass in UTC, London, Tokyo and Los Angeles,
  and fail in Sydney, whose clocks change within the days drawn.
- **Affects:** fixtures and tapes run in UTC, and a tool that splits days in local time has a test in
  a zone with a change.
- **Fixed when:** it isn't a bug: a day there is 23 or 25 hours.

## Lip Gloss takes any string for a colour

- **Seen:** Lip Gloss 2.1.1, 2026-12-23
- **What happens:** `lipgloss.Color` returns no error. `"212"` is a palette colour, `"-5"` becomes 5,
  `"16777215"` is white, and `"#12345"` or a typo is no colour at all.
- **Affects:** a theme loader checks for `#RRGGBB` itself, or a mistake in a theme file shows only on
  screen.
- **Fixed when:** it reports a value it can't read.
