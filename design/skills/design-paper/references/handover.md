# Handing a design over

Read this when a design is finished, or looks it, and something will be built from it. It says what must be true by then, not the steps to get there: go round as often as it takes. A change of a board or two needs only its line in the list and its picture kept true.

## The design has been checked whole

- **Someone fresh opens every board:** agents that didn't draw it, each with pages of its own, keeping a tally of the boards it opened. A check that goes by subject leaves boards unopened, and nobody notices which.
- **They bring back:**
  - every feature, in its user's words, with the boards that show it;
  - what's drawn that nobody decided, and what's decided that nobody drew;
  - each place a board disagrees with a decision or with another board, both quoted;
  - the missing halves: undoing it, it failing, nothing there yet, a great deal there, a second person at the same moment, each role, a small screen;
  - what's hard, where the boards and the decisions together don't say how it works.
- **Where the design replaces something that exists,** one of them also lists what that does today and no board mentions, so nothing goes without someone choosing to lose it.
- **What comes back is sorted.**
  - A board that lags a decision is brought up to it: in place where an accepted design already shows how, and as a proposal where the how has to be drawn, as "What goes below the rule" in SKILL.md says.
  - A decision that lags a board the person has since accepted is brought up to the board, in the project's record.
  - Where it isn't clear which came last, the person says.
  - A gap is drawn, and goes to Proposed.
  - What's hard is talked through with the person before it's drawn or built, starting where being wrong costs most.
- **Then what changed is looked at again.** The design is whole when a round brings back nothing that matters.

## One list says what's built

- **A line for each feature,** in plain words, grouped as its user would think of them: its name, what someone can do, and its boards, by page and board alone (`3.28`), so a redesign leaves the line right. A line with no board yet, or still to talk through, says so.
- **The list is what's built, the boards are how it looks, and the project's record is why.** A drawing isn't a promise of a feature: what isn't on the list isn't built.
- **It lives in the project,** beside the spec, and stays true: a feature added, dropped or drawn elsewhere changes its line at once.
- **The person reads it** before the build is planned, and takes off what they don't want.

## Each board is a picture on disk

Whoever builds or reviews a screen then looks at a file, with no need of Paper.

- **Every canonical board** is exported with `export`, as WebP at 2x, and saved by its whole number: `3.28.2.webp`. Where `export` answers with a link, download it then, as the link lasts a day.
- **One folder in the project, ignored by git,** since Paper makes it again at any time. An index beside the pictures gives Paper's id for the file, then for each board its number, name, Paper's id and when it was exported.
- **When a board changes, its picture is made again in the same round,** and a new version's picture takes the old one's place. A stale picture is worse than none.
- **A picture shows the look, never the exact values.** Sizes, words, components and tokens come from the board's code, through `export_jsx`. Whoever builds a screen needs both.

## Then

It can be built from. A build skill, where there is one, says how the list becomes a plan and how each screen is held to its boards.
