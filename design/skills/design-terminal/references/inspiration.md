# Other tools worth learning from

What to take from each, and what to avoid. "Flow" means drawn in the terminal's normal flow; the rest
are full screen.

## Many tasks at once

- **Bazel** (flow) holds up for hundreds of tasks at any width: a count (`[1,234 / 5,678] 8 actions
  running`) and only the few longest-running actions, pinned at the bottom, with errors printed above
  into the scrollback.
- **Docker buildx** (flow) shows a running step's last few log lines, dimmed, and collapses a finished
  one to a line. Avoid losing the log with the collapse.
- **Turborepo and Nx** list tasks on the left with the chosen one's log on the right, never
  interleaved; Nx pins two side by side. Avoid what their users report: the list scrolling instead of
  the log, failures swallowed, and logs lost on exit unless they're printed again.
- **process-compose** marks a process with output not yet seen (◆) and one silent for over 5 seconds
  (◇).
- **Pulumi `up`** (flow) redraws a live tree whole, which outgrows the terminal on a large run and
  sinks what started last out of sight. Keep only what's running live, and print what finishes
  above it.

## Previewing and approving changes

- **Pulumi** puts a change symbol in each row's margin and names the properties that change, and its
  prompt offers yes, no (the default) and details, which prints the diff and asks again.
- **tf-summarize** groups changes by kind, so what gets destroyed sits in a block of its own.
- **Atlantis** gives each project a header and a one-line count with the detail folded beneath, under
  one line for the whole. Sum the counts over every part: it once counted only the first.
- **terraprism** folds large values by default, and shows a changed multi-line one as a line diff.
- **Terragrunt's run report** makes "early exit" an outcome of its own, naming the failure that
  caused it.

## Moving around and drilling down

- **k9s** shows one table at a time, titled with its scope and count: `:` switches what's listed, Enter
  drills in, Esc comes back, and breadcrumbs say where you are. It's cramped below about 110 columns.
- **lazygit** stacks panels beside a detail pane that follows the cursor, with the focused pane's keys
  in the footer, and stacks them all when narrow.
- **yazi** fits a fixed hierarchy with Miller columns (parent, current, preview), dropping one when
  narrow.
- **broot** trims a whole tree to fit, counting what's hidden, and shows each match of a filter in its
  path.
- **ncdu** shows one level at a time, each row with the total of all beneath it.
- **gh-dash** makes saved filters into tabs, and moves its preview pane below the list when narrow.
