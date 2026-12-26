# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## The rules shadcn's components trip

- **Seen:** shadcn 4.24.1, oxlint 1.98.0, 2026-12-16
- **What happens:** shadcn's generated components fail `jsx-a11y/label-has-associated-control`, `jsx-a11y/prefer-tag-over-role`, `react/no-array-index-key` and `react/only-export-components`, so the `components/ui/**` override turns those four off.
- **Affects:** the scoped lint override on `components/ui/**`.
- **Fixed when:** turning one of the four back on reports nothing in `components/ui/`. Then remove it from the override. Restyling a component often gets there by itself.

## `shadcn add --diff` shows formatting as changes

- **Seen:** shadcn 4.24.1, oxfmt 0.84.0, 2026-12-25
- **What happens:** `--diff` says "Formatting-only changes" when a file differs from the registry's in format alone. Once the file has any other change, such as one class restyled, it shows every formatting difference too, and the real changes are lost among them: a button with two classes changed showed nearly every line.
- **Affects:** how shadcn's later changes are read. Overwriting, formatting and reading `git diff` shows only the real ones.
- **Fixed when:** a component formatted the house's way, with one class changed, shows only that class in `--diff`.

## `shadcn add` adds nothing where nobody answers

- **Seen:** shadcn 4.24.1, 2026-12-26
- **What happens:** adding a component that's built on one the app has, as a dialog is on a button, stops to ask whether to overwrite it, with `--yes` or without. With no terminal to answer, it writes nothing and exits 0. `--overwrite` adds it, and writes shadcn's button over the app's.
- **Affects:** adding a component from a script or an agent's shell. From a clean tree, use `--overwrite`, then `git restore` each component the app already had.
- **Fixed when:** `shadcn add dialog --yes < /dev/null`, with a changed `button.tsx`, adds `dialog.tsx` or exits with an error.

## shadcn's `Alert` interrupts a screen reader

- **Seen:** shadcn 4.24.1, on the UI SDK base, 2026-12-25
- **What happens:** `Alert` always sets `role="alert"`, which has a screen reader read it out at once, over whatever it was saying.
- **Affects:** a note that's there when the page loads. Take the role out of the component as it comes in, and have the caller pass it for a message that appears because something went wrong.
- **Fixed when:** `alert.tsx` as shadcn writes it has no role of its own.
