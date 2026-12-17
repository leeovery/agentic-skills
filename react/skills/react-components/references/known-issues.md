# Known issues

Version-bound behaviour this skill's rules work around. Each entry says what was seen, on which versions and when, and how to tell it's fixed. Check an entry against the project's lock file before relying on it; drop it once it no longer holds.

## The rules shadcn's components trip

- **Seen:** shadcn 4.24.1, oxlint 1.98.0, 2026-12-16
- **What happens:** shadcn's generated components fail `jsx-a11y/label-has-associated-control`, `jsx-a11y/prefer-tag-over-role`, `react/no-array-index-key` and `react/only-export-components`, so the `components/ui/**` override turns those four off.
- **Affects:** the scoped lint override on `components/ui/**`.
- **Fixed when:** turning one of the four back on reports nothing in `components/ui/`. Then remove it from the override.
