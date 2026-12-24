# Other tools worth learning from

What to take from each, what to avoid, and the size it goes cramped below.

## Many tasks at once

- **Bazel** holds up for hundreds of tasks at any width: a count, and only the few longest-running
  actions, pinned at the bottom.
- **Docker buildx** shows a running step's last few log lines and collapses a finished one. Avoid
  losing the log with the collapse.
- **Turborepo and Nx** keep each task's log apart. Avoid what their users report: the list scrolling
  instead of the log, failures swallowed, and logs lost on exit unless they're printed again.
- **process-compose** marks a process with output not yet seen (◆), and one silent for over 5 seconds
  (◇).
- **Pulumi `up`:** avoid its live tree redrawn whole, which outgrows the terminal on a large run and
  sinks what started last out of sight.

## Previewing and approving changes

- **Pulumi's** prompt offers yes, no (the default) and details, which prints the diff and asks again.
- **tf-summarize** groups changes by kind, so what gets destroyed sits in a block of its own.
- **Atlantis** folds each project under a one-line count. Sum the counts over every part: it once
  counted only the first.
- **terraprism** folds large values by default, and shows a changed multi-line one as a line diff.
- **Terragrunt's run report** makes "early exit" an outcome of its own, naming the failure that
  caused it.

## Moving around and drilling down

- **k9s** titles its one table with its scope and count. It's cramped below about 110 columns.
- **lazygit, yazi and gh-dash** each drop or restack a pane when narrow: panels stacked, the parent
  column gone, the preview under the list.
- **broot** trims a whole tree to fit, counting what's hidden, and shows each match of a filter in its
  path.
- **ncdu** gives each row the total of all beneath it.
