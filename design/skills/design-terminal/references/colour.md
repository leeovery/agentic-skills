# Colour, marks and glyphs

The colour model follows who owns the screen. Ask about it only where the tool gives a reason to
differ:

- **A tool that prints into the scrollback takes one accent,** even with a full-screen view or two,
  so long as those are short visits.
- **A tool that owns its screen for long stretches takes themes,** which only pay off where the tool
  paints its own canvas.

**Settle the colour after the look.** Every look in a round shares a stand-in accent, or the default
theme, so none is picked for its colour.

## Marks, glyphs and attributes

- **Meaning never rests on colour alone.** Every state has a mark of its own (`✓ ! ✗ ○ ●`), so a frame
  read as `.txt` says all that the coloured one does.
- **Anything told by its background needs a glyph too,** as `NO_COLOR` and a theme that paints nothing
  take the background away: a bar's track is `░` under a `█` fill, a chosen button is bracketed, a
  heat shade is the glyph's density (`· ░ ▒ ▓ █`).
- **Bars on neighbouring rows are line bars** (`━` on `─`), or have a blank row between them, as full
  blocks one above another fuse into a slab.
- **The glyph set is box drawing, blocks and shapes.** No emoji unless the spec chooses them, as
  terminals disagree on how many cells some take (`references/known-issues.md`). Nerd Font glyphs sit
  behind a setting, off by default: the tool can't tell whether the font has them, and one that
  doesn't draws a box.
- **Bold, faint and reverse are the only attributes,** as terminals differ on the rest. Underline marks
  a link, and nothing else.
- **`NO_COLOR` drops colour and keeps bold, faint and reverse,** which stands in for a band. Only plain
  output (`references/views.md`) drops every code.

## One accent over the terminal's colours

- **Statuses use the terminal's own sixteen colours,** so the user's theme fits them to its background:
  green done, yellow needs a look, red failed.
- **One brand colour, the accent:** 24-bit where `COLORTERM` says `truecolor` or `24bit`, the nearest
  xterm-256 colour where `TERM` says 256, a named ANSI colour otherwise.
- **Names bold, metadata faint** (times, counts, reasons, rules), as faint falls below the text floor in
  most terminal themes: only for what a reader can miss. A line saying what the tool did is in the
  normal ink.
- **The tool paints no background,** except a band made from the terminal's own (below).

**The accent has to read on a background the tool doesn't own.** Give it a shade for dark backgrounds
and one for light, picked by asking the terminal (below), as one mid-tone for both is enough for a
mark but not for text. Draw the candidates on one of each, in a round of their own.

**Check each shade, and its nearest 256-colour,** against the floors on the common backgrounds: Nordfox
`#2E3440`, Tokyo Night `#1A1B26`, Catppuccin Mocha `#1E1E2E`, Solarized Dark `#002B36` and black;
Dayfox `#F6F2EE`, Catppuccin Latte `#EFF1F5`, Solarized Light `#FDF6E3` and white.

**Keep the accent's hue away from the statuses'.** Light themes darken yellow towards orange (Dayfox's
is `#AC5402`), so a warm accent reads as a warning there. Blue is safe on both.

**A band for the chosen row** is the accent mixed into the terminal's background (22% reads well), so
it suits light and dark alike. It's drawn only where the terminal answered with its background and has
256 colours or more; without that, the row's mark carries it alone.

**The chosen row's words are in the normal ink,** its mark alone keeping its colour, as the floors hold
on a band too. There, faint text comes to 2.5 : 1 in Nordfox, and its red to 2 : 1.

## Themes

Where the person has another themed tool, keep its token names and theme-file format, so themes move
between tools. Add a token only for what the base set can't name, in the tool's own namespace (a
chart's in `viz.*`).

- **A token is named for its meaning and prominence,** never its hue or the place it's first used, and
  two that differ by a shade nobody would see are one. A base set that holds up: `text.primary`,
  `text.secondary`, `text.tertiary`, `text.muted`, `text.subtle`, `text.faint`, `text.on-selection`,
  `text.on-attention`, `accent.primary`, `accent.key`, `accent.mode`, `accent.attention`,
  `state.positive`, `state.destructive`, `canvas`, `bg.selection`, `bg.attention`, `bg.subtle`,
  `border`.
- **Every colour comes from a token.** A test draws every view under two made-up palettes and fails
  on any of the first's colours left under the second, as that spot was never moved onto the theme.
- **A theme is built in, or a file** in the tool's own config format, or of `token = #RRGGBB` lines
  where it has none. The loader refuses any other value itself, as colour libraries accept more than a
  theme means (`references/known-issues.md`).
- **One theme is chosen, or a pair,** one for a light terminal and one for a dark.
- **One theme paints nothing,** for a terminal with a transparent or image background: it draws in the
  terminal's own sixteen colours, with glyphs for what others paint. So "no canvas" and "no colour"
  are two switches in the code, not one.
- **Settle the colours before the screens are built.** Draw every tint and text token on its canvas in
  one swatch, light and dark, for the person to judge in a real terminal, and stop there if none
  works. Light tints on a light canvas are the usual failure, and the numbers don't settle them.
- **A round draws in the default theme,** with one frame in each other theme where it changes colour.

## Contrast floors

They hold for both models:

| Pairing | Floor |
|---|---|
| Text on its ground (the background, the canvas, a band) | 4.5 : 1 |
| A mark or bar that carries a UI distinction | 3 : 1 |
| A tint (a selection band, a track) against its ground | 1.1 : 1, perceptible |

A test measures every pairing the tool chooses, in every theme, and that tokens meant to differ
(positive and destructive, say) do, since two equal ones clear every floor. The numbers are a floor,
not the judgement: what reads washed out gets more contrast, in the token itself, never a lower floor.

## The terminal's background

**Asking for it** (OSC 11), to pick a shade, a theme from a pair, or a band:

- Follow it with a device attributes query (DA1), which practically every terminal answers, so one
  that ignores OSC 11 is known at once. Wait up to 150 ms in raw mode. Late replies are input to take
  out (`references/input.md`).
- **Hold the first frame until it's settled,** and don't change after, as painting one theme and then
  flipping to the other flashes. A single chosen theme has nothing to wait for.
- **No answer means dark,** and a setting pins the theme, since some terminals and multiplexers don't
  answer, or answer differently from one launch to the next.
- Never ask when output isn't a terminal, or from a job in the background.

**Owning it.** A full-screen tool with themes paints its canvas on every cell and sets the terminal's
background to it (OSC 11), so the padding round the cells matches. On the way out it sets back the
colour it found, or resets it (OSC 111) where the terminal gave none, or gave the tool's own canvas,
which an earlier copy left behind when it was killed.
