# Colour, marks and glyphs

A terminal tool uses one of two colour models. Ask the person, with a recommendation, before the
looks are drawn. What decides it is whether the tool owns its screen:

- **A tool that prints into the scrollback takes one accent,** even with a full-screen view or two,
  so long as those are short visits.
- **A tool that owns its screen for long stretches takes themes,** which only pay off where the tool
  paints its own canvas.

## Marks and glyphs

- **Meaning never rests on colour alone.** Every state has a mark of its own (`✓ ! ✗ ○ ●`), so a frame
  read as `.txt` says all that the coloured one does.
- **Anything told by its background needs a glyph too,** as `NO_COLOR` and a theme that paints nothing
  take the background away: a bar's track is `░` under a `█` fill, a chosen button is bracketed, a
  heat shade is the glyph's density (`· ░ ▒ ▓ █`).
- **The glyph set is box drawing, blocks and shapes.** No emoji unless the spec chooses them, as
  terminals disagree on how many cells some take (`references/known-issues.md`). Nerd Font glyphs sit
  behind a setting, off by default: the tool can't tell whether the font has them, and one that
  doesn't draws a box.

## One accent over the terminal's colours

- **Statuses use the terminal's own sixteen colours,** so the user's theme fits them to its background:
  green done, yellow needs a look, red failed.
- **One brand colour, the accent:** 24-bit where `COLORTERM` says `truecolor` or `24bit`, the nearest
  xterm-256 colour where `TERM` says 256, a named ANSI colour otherwise.
- **Names bold, metadata faint** (times, counts, reasons, rules). A line saying what the tool did is in
  the normal ink.
- **`NO_COLOR` drops every styling code,** bold and faint included: the marks carry the meaning.
- **The tool paints no background,** except a band made from the terminal's own (below).

**The accent has to read on a background the tool doesn't own.** Give it a shade for dark backgrounds
and one for light, picked by asking the terminal (below). One mid-tone for both reaches 3.3 : 1 at
best on a pair such as Nord's dark and light, enough for a mark but not for text. Check each shade,
and its nearest 256-colour, which can miss a floor the 24-bit one clears, on the common backgrounds:
Nordfox, Tokyo Night, Catppuccin Mocha, Solarized Dark and black; Dayfox, Catppuccin Latte, Solarized
Light and white. Draw the candidates on a dark and a light background, in a round of their own.

**Keep the accent's hue away from the statuses'.** Light themes darken yellow towards orange (Dayfox's
is `#AC5402`), so a warm accent reads as a warning there. Blue is safe on both.

**A band for the chosen row** is the accent mixed into the terminal's background (22% reads well), so
it suits light and dark alike. It's drawn only where the terminal answered with its background and has
256 colours or more; without that, the row's mark carries it alone.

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
- **Every colour comes from a token.** A test draws every fixture under two made-up palettes and fails
  on any of the first's colours left under the second, as that spot was never moved onto the theme.
- **A theme is built in or a file of `token = #RRGGBB` lines,** and the loader refuses any other value
  itself, as colour libraries accept more than a theme means (`references/known-issues.md`).
- **One theme is chosen, or a pair,** one for a light terminal and one for a dark.
- **`NO_COLOR` paints no canvas and no colour,** but keeps bold, and reverses what a band would show.
- **One theme paints nothing,** for a terminal with a transparent or image background: it draws in the
  terminal's own sixteen colours, with glyphs for what others paint. So "no canvas" and "no colour"
  are two switches in the code, not one.
- **Settle the colours before the screens are built.** Draw every tint and text token on its canvas in
  one swatch, light and dark, for the person to judge in a real terminal, and stop there if none
  works. Light tints on a light canvas are the usual failure, and the numbers don't settle them.
- **A round draws in the default theme,** with one frame in each other theme where it changes colour.

### Contrast floors

| Pairing | Floor |
|---|---|
| Text on its ground (the canvas, a band) | 4.5 : 1 |
| A mark or bar that carries a UI distinction | 3 : 1 |
| A tint (a selection band, a track) against the canvas | 1.1 : 1, perceptible |

A test measures every pairing in every theme, and that tokens meant to differ (positive and
destructive, say) do, since two equal ones clear every floor. The numbers are a floor, not the
judgement: what reads washed out gets more contrast, in the token itself, never a lower floor.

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
