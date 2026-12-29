# notes-entry.md

Copy each block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says. Two blocks: the component, and an entry.

## The component

Written once per file with `write_jsx_component`, before NotesBoard.

```tsx
/** File furniture, never used in a design. One line on a page's notes board, Notes · your comments, for one comment: the person's words in short, what changed, and the board to look at. Name each placed entry Entry · <subject>. */
export default function NotesEntry({
  quote = "“We don't need a little footer line like this.”",
  changed = 'In place. The footer line on the empty page is gone.',
  lookAt = '9.1.1 · Empty list · first run',
  style,
}: {
  /** The person's words in short, in curly quotes. */
  quote?: string;
  /** What changed, opening In place. or Proposed. */
  changed?: string;
  /** The board to look at: a canonical board by number, a proposal by its card's name. */
  lookAt?: string;
  style?: React.CSSProperties;
}) {
  return (
    <div
      layer-name="Entry"
      style={{
        display: 'flex',
        flexDirection: 'column',
        gap: 6,
        paddingTop: 20,
        borderTopWidth: 1,
        borderTopStyle: 'solid',
        borderTopColor: 'var(--color-paper-line)',
        boxSizing: 'border-box',
        ...style,
      }}
    >
      <div layer-name="Quote" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '13px', lineHeight: '20px', fontStyle: 'italic', color: 'var(--color-paper-ink-soft)' }}>{quote}</div>
      <div layer-name="Changed" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '13px', lineHeight: '20px', color: 'var(--color-paper-ink)' }}>{changed}</div>
      <div layer-name="Look at" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>{lookAt}</div>
    </div>
  );
}
```

## An entry

Each entry after a notes board's first, written with `write_jsx` into the board's NotesBoard instance: `targetNodeId` the instance, `slot: "children"`, `mode: "insert-children"`.

```jsx
import NotesEntry from 'paper:components/{{NOTES_ENTRY_ID}}';

<NotesEntry key="{{SUBJECT}}" layer-name="Entry · {{SUBJECT}}" quote="“{{THEIR_WORDS}}”" changed="{{WHAT_CHANGED}}" lookAt="{{LOOK_AT}}" />
```
