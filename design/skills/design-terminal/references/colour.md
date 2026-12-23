# Colour

A terminal tool uses one of two colour models, and the person chooses per tool. Ask with a
recommendation before the looks are drawn, because the looks keep it (`references/spec.md`, stage 1).
The deciding question is whether the tool owns its screen:
- **A runner that prints into the scrollback takes one accent,** even with a full-screen view or
  two, so long as it never takes over the background and its full-screen views are short visits.
- **A tool that owns its screen for long stretches takes themes.** A theme only pays off where the
  tool paints its own canvas.

## One accent over the terminal's colours

Right for a command that prints into the user's scrollback and leaves.

- **Statuses use the terminal's own sixteen colours,** so the user's theme decides how they look:
  green done, yellow needs a look, red failed.
- **One brand colour, the accent,** chosen per tool (`#5FD7AF`, say): in 24-bit where `COLORTERM` is
  `truecolor` or `24bit`; as the nearest xterm-256 colour where `TERM` says 256 (`#5FD7AF` is exactly
  colour 79); as a named ANSI colour otherwise (cyan, magenta).
- **Names bold, metadata faint** (SGR 2): times, counts, reasons, rules. Faint is for metadata only;
  a line saying what the tool did is in the normal ink.
- **`NO_COLOR` turns colour off;** `FORCE_COLOR` turns it on where the runtime reads it. With colour
  off the output carries no escape codes at all, and the marks carry the meaning.
- **Meaning never rests on colour alone:** every state has its own mark (`✓ ! ✗ ○ ●`), so a frame read
  as `.txt` says everything a coloured one does.
- **The terminal's background is the user's.** The tool paints none of its own, except a band where
  it asks the terminal for its background first (below).

### A background the tool doesn't own

An accent printed over the user's background must read on whatever background is there. Ways tools
handle it, from least to most work:
- **Only the terminal's sixteen colours** (git, ripgrep, lazygit's defaults): the user's theme already
  fits them to its background. No brand colour, and "blue" differs between themes.
- **A mid-tone accent:** one colour with relative luminance near 0.2 clears about 3.3 : 1 on both Nord's
  dark and light backgrounds. That's enough for a mark (3 : 1), but not for text (4.5 : 1).
- **A shade for dark backgrounds and one for light,** chosen by asking the terminal its background
  (OSC 11), then `COLORFGBG`, then dark (Lip Gloss's adaptive colours, glow, fzf's `--color=light`
  and `dark` presets). Check each shade against the common backgrounds of its kind (dark: Nordfox,
  Tokyo Night, Catppuccin Mocha, Solarized Dark, black; light: Dayfox, white, Solarized Light,
  Catppuccin Latte), and its nearest 256-colour too, which can miss the floor when the truecolor
  shade clears it. Draw the candidates on both backgrounds in Paper, a round of their own.
- **Keep a warm accent away from the statuses.** Light themes darken yellow towards orange (Dayfox's
  is `#AC5402`), so a terracotta or orange accent reads as a status on a light terminal, and its
  256-colour fallback lands on orange-brown or red. A hue the statuses don't use, such as blue, is
  safe on both backgrounds.
- **Colours the user sets** (k9s skins, lazygit's theme config, fzf `--color`): for a tool used for
  long stretches.
- **The terminal enforces contrast itself:** Ghostty's `minimum-contrast`, iTerm2's minimum contrast,
  Windows Terminal's `adjustIndistinguishableColors`. It's a safety net the tool can't rely on.

A single accent with no light shade reads less well on a light background.

In termgrid: statuses as `'green'`, `'yellow'`, `'red'` (ANSI colours), the accent as its hex,
metadata as `faint=True`, everything else `'default'`. The frames draw in the theme the user is
likeliest to have (the person's own terminal theme; termgrid has Nordfox and Nord built in) and read
right in any.

## Themes

Where the person has more than one themed tool, keep a new tool's token names and theme-file format
identical to theirs, so themes move between tools. Add a token only for something the base set
can't name, and keep it in the tool's own namespace, as charts keep theirs in `viz.*`. A full-screen
tool paints its canvas. A tool that draws in the flow chooses its pair from the terminal's
background, so its colours read on whatever background is there.

- **Tokens name a colour's meaning and prominence, never its hue.** A base set of 19 that has held
  up: `text.primary`, `text.secondary`, `text.tertiary`, `text.muted`, `text.subtle`, `text.faint`,
  `text.on-selection`, `accent.primary`, `accent.key`, `accent.mode`, `accent.attention`,
  `state.positive`, `state.destructive`, `canvas`, `bg.selection`, `bg.attention`, `bg.subtle`,
  `border`, `text.on-attention`; then a part's own tokens, such as the charts', each worked out from
  the base where a theme leaves it out.
- **Every colour comes from the token list.** A surface that needs another colour adjusts the token,
  never adds a special case.
- **Themes are built in, or read from theme files** by the same keys. One theme is chosen, or a pair:
  one for a light background and one for a dark.
- **The pair is picked by asking the terminal its background** (OSC 11), followed by a device
  attributes query (DA1) that every terminal answers, so one that ignores OSC 11 is known at once.
  The terminal is put in raw mode for the answer and given a short time (up to 150 ms is enough);
  late answers are read and dropped for a moment after, so they never reach the shell or read as
  keys. Never asked when output isn't a terminal or the process is in the background.
- **The canvas is painted on every cell,** and every other colour is read against it.
- **`NO_COLOR` draws without colour,** marks and weight carrying the meaning.

### Contrast floors

| Pairing | Floor |
|---|---|
| Text on its ground (the canvas, a band) | 4.5 : 1 |
| A mark or bar that carries a UI distinction | 3 : 1 |
| A tint (a selection band, a track) against the canvas | 1.1 : 1, perceptible |

Measure every pairing in every theme, light and dark, with a test. The numbers are a floor, not the
judgement: the person looks at each light and dark surface in a real terminal, and a pairing that
clears the floor but reads washed out gets more contrast. The remedy is always more contrast, never
a lower floor, and it goes into the token itself. Record the pinned values, their ratios and the
person's decision in a file beside the captures.

In termgrid: name the styles after the tokens (`'text.muted': tg.pen('#939EB2')`), one styles map
per theme, and give the canvas colour as each pen's background or the Theme's background.

## A band from the terminal's background

A cursor row can carry a band of the accent mixed into the terminal's background (22% reads well),
which reads on light and dark themes alike. It needs the background, so it's drawn only where the
terminal answered OSC 11 before the first prompt opened and has 256 colours or more; without an
answer, no band, and the `▌` mark carries the row alone.

## Colour in Paper and VHS

Paper and the tapes draw in the same terminal theme: `termgrid.py theme nordfox` prints the
`Set Theme` line for `look.tape`, and the round script draws with `tg.NORDFOX`; for another theme,
`tg.Theme.from_vhs(line)` reads its `Set Theme` line. Faint draws halfway from its ink to its ground,
as Ghostty does by default. A themed tool draws a round in its default theme, and one frame in each
other built-in theme where the round changes colour.
