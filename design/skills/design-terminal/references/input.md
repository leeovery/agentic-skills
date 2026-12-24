# Input, signals and leaving the terminal

## Keys

- **Input typed before a question is drawn is thrown away** (`tcflush`), so a stray key never answers
  it.
- **A tool that took raw mode discards what's unread as it leaves,** or the shell runs it. A run that
  never read keys leaves it alone, as the user may have typed the next command ahead.
- **A lone ESC is held for the reader's escape timeout** (50 ms is usual), then read as the Escape
  key, so Esc then Enter cancels rather than reading as Alt+Enter.
- **The terminal's replies arrive as input.** Take out every one, whatever asked for it: it can come
  late, split across reads, ended by BEL, `ESC \` or the C1 ST, and once for each terminal attached
  through a multiplexer. Hold an unfinished one for a moment (100 ms) and a bounded length, then drop
  it; never read any part of it as keys.
- **Check that every chord the design binds arrives,** in each terminal the tool is used in and
  through a multiplexer, as either can keep a chord for itself. Read it with a few lines that take raw
  mode and print each key's bytes: outside raw mode, as under `cat -v`, some keys act instead of printing.
- **Choose keys that every keyboard in use can reach,** a phone's on-screen one where a phone is
  listed, and pairs that say their direction (`<` `>`, not `,` `.`).

## The mouse

Off by default. Turning it on takes the terminal's own text selection, which moves to a modifier
(Option in iTerm2, Shift in most others), so it's for full-screen views alone, and the help names the
modifier. A click does what a key does where that only changes what's shown; anything that changes
state takes keys alone, as clicks go astray.

## Ctrl-Z

- **A run leaves the stop alone.** There's nothing to build, but on `fg` the next redraw starts
  wherever the shell left the cursor, so it draws over the shell's lines and strands rows of the old
  region above.
- **Prompts and full-screen views catch it and redraw on return,** as in raw mode Ctrl-Z is a key like
  any other, and unless the tool acts on it nothing happens. Show the cursor, put the terminal's modes
  and the signal's default action back, then raise SIGTSTP again on the whole process group, so a
  parent such as npx stops too; on return, take the modes again and redraw. It costs that code, and a
  race with any spinner frame drawn as the shell takes over.

**Never raise SIGSTOP instead.** In an orphaned process group (the tool run straight from
`tmux new-session` or `ssh -t`) the kernel drops SIGTSTP, as no shell is there to continue the job,
but it honours SIGSTOP, and the tool freezes for good.

## Leaving

- **Every exit the tool can catch** (quitting, an interrupt, a terminate, a recovered crash) puts back
  the cursor, the modes and the background (`references/colour.md`).
- **An interrupted run says so:** what it was holding, what to do next, then a cancelled line, and
  exit 130, or 143 for a terminate.

Test all of this through a real pseudo-terminal: a pipe has no raw mode, no typed-ahead and no job
control.
