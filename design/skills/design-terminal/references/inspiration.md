# Other tools worth learning from

Public terminal tools, grouped by the job they do well. "Flow" means drawn in the terminal's normal flow, with the scrollback kept. "Full screen" means drawn on the alternate screen.

## Many tasks at once

- **Bazel** (flow). A live block pinned at the bottom: `[1,234 / 5,678] 8 actions running`, plus the few longest-running actions. Errors print above the block and stay in the scrollback. It's the model that holds up for hundreds of tasks at any width.
- **Docker buildx** (flow). A `[+] Building 12.3s (8/15)` header and one line per step with its time. A running step shows its last few log lines dimmed, and a finished step collapses to one line. Weakness: once collapsed, those log lines are gone.
- **Turborepo 2 and Nx 21** (full screen). A task list on the left and the selected task's log on the right, one task at a time rather than interleaved. Nx adds `/` to filter and can pin two logs side by side. Weaknesses reported by users: the list scrolling instead of the log, failures swallowed, logs lost on exit unless printed again. <https://turborepo.dev/blog/turbo-2-0>, <https://nx.dev/blog/nx-21-terminal-ui>
- **process-compose** (full screen). A process table with a log pane, each pane switching between half and full screen. It marks a process with new unseen output (◆) and one silent for more than 5 seconds (◇). <https://f1bonacc1.github.io/process-compose/tui/>
- **A live tree that redraws whole** (Pulumi `up`, flow) outgrows the terminal on large runs, and resources that started most recently sink out of sight. Keep only what's running live, and print what finishes above it.

## Previewing and approving changes

- **Pulumi `up`** (flow). Each resource line carries a change symbol in the margin and names the properties that change (`[diff: ~tags]`). The prompt offers yes, no (the default) or details. Details prints the diff, then asks again.
- **tf-summarize.** Groups a plan's changes by kind (add, update, recreate, delete, import), so what gets destroyed sits in a block of its own. <https://github.com/dineshba/tf-summarize>
- **Atlantis plan comments.** Each project has a header and a one-line count, with the plan collapsed beneath, plus one overall line ("3 projects, 2 with changes"). Counts must be summed across every unit; Atlantis showed only the first unit of a Terragrunt stack.
- **terraprism** (full screen). Folds large maps and heredocs by default, and shows a changed heredoc (policy JSON) as a line diff. <https://github.com/CaptShanks/terraprism>
- **Terragrunt's run report.** "Early exit" is an outcome of its own, with its cause naming the failed unit it depended on. <https://docs.terragrunt.com/features/stacks/run-report/>

## Moving around and drilling down

- **k9s** (full screen). One table at a time, titled with its scope and count. `:` switches what's listed, `/` filters. Enter drills in and Esc comes back, with breadcrumbs at the bottom. Single keys open describe, logs and YAML. It feels cramped below about 110 columns.
- **lazygit and lazydocker** (full screen). Panels stacked on the left and a detail pane on the right that follows the cursor. A footer shows the keys that apply in the focused pane, `?` lists every key, and popups ask for confirmation. Panes cycle through normal, half and full size, and the layout stacks on its own when the terminal is narrow.
- **yazi and ranger** (full screen). Miller columns: parent, current, preview. They fit a fixed hierarchy well, and drop to two columns when narrow. Terragrunt's experimental `terragrunt browse` (v1.1.3) uses them for units, filling in details while discovery finishes.
- **broot** (full screen). Shows a whole tree trimmed to fit, with a count of what's hidden. Typing fuzzy-filters the entire tree and shows each match in its path.
- **ncdu** (full screen). One level at a time, sorted, with each row's rollup of everything beneath it.
- **gh-dash** (full screen). Saved filters appear as tabs. A preview pane sits on the right, and moves below the list when the terminal is narrow.

## Terragrunt and Terraform terminal UIs

These are worth checking before designing anything for infrastructure runs:
- **terragrunt-tui:** shows the dependency waves before a run. <https://github.com/BranchBrace/terragrunt-tui>
- **tgdash:** a dashboard of units with change counts and finish estimates from past runs. <https://github.com/garbas/tgdash>
- **terrax:** Miller columns, then `run --all` on the chosen folder. <https://github.com/israoo/terrax>
- **tfui:** k9s-style, with risk badges. <https://github.com/lmarqs/terraform-ui>
- **tftui:** a state browser. <https://github.com/idoavrah/terraform-tui>
