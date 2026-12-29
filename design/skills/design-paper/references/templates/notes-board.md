# notes-board.md

Copy each block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says. Three blocks: the component, its board on Furniture, and a page's notes board.

## The component

Written once per file with `write_jsx_component`, after NotesEntry.

```tsx
import NotesEntry from 'paper:components/{{NOTES_ENTRY_ID}}';

/** File furniture, never used in a design. A page's notes board, Notes · your comments: Claude's answers to the person's comments on that page, one NotesEntry per comment. Placed as the one instance in a top-level artboard of that name, left of the page's first canonical board, at left -640, top 0. Deleted once every comment on the page is resolved. */
export default function NotesBoard({
  kicker = '3 · Editor · 17 Dec',
  children = [<NotesEntry key="entry" layer-name="Entry · footer line" />],
  style,
}: {
  /** The page's name and the date: 3 · Editor · 17 Dec. */
  kicker?: string;
  /** One NotesEntry per comment. */
  children?: JSX.Element[];
  style?: React.CSSProperties;
}) {
  return (
    <div
      layer-name="Notes · your comments"
      style={{
        display: 'flex',
        flexDirection: 'column',
        gap: 28,
        width: 480,
        height: 'fit-content',
        padding: 48,
        boxSizing: 'border-box',
        overflow: 'clip',
        overflowWrap: 'anywhere',
        fontSynthesis: 'none',
        WebkitFontSmoothing: 'antialiased',
        MozOsxFontSmoothing: 'grayscale',
        backgroundColor: 'var(--color-paper-tile)',
        ...style,
      }}
    >
      <div layer-name="Heading" style={{ display: 'flex', flexDirection: 'column', gap: 10 }}>
        <div layer-name="Kicker" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>{kicker}</div>
        <div layer-name="Title" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '30px', lineHeight: '36px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>Your comments</div>
      </div>
      <div layer-name="Entries" style={{ display: 'flex', flexDirection: 'column', gap: 20 }}>
        {children}
      </div>
    </div>
  );
}
```

## Its board on Furniture

Written once per file with `write_jsx`, into the Furniture page's root. It shows NotesEntry too.

```jsx
import NotesBoard from 'paper:components/{{NOTES_BOARD_ID}}';
import NotesEntry from 'paper:components/{{NOTES_ENTRY_ID}}';

<div layer-name="Notes board" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, width: 1440, height: 'fit-content', display: 'flex', flexDirection: 'column', gap: 40, paddingTop: 56, paddingInline: 64, paddingBottom: 64, overflow: 'clip', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-tile)' }}>
  <div layer-name="Header" style={{ display: 'flex', alignItems: 'end', justifyContent: 'space-between', gap: 64 }}>
    <div layer-name="About" style={{ display: 'flex', flexDirection: 'column', gap: 10, width: 720, flexShrink: 0 }}>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>Furniture / Notes board</div>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '30px', lineHeight: '36px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>Notes board</div>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '14px', lineHeight: '22px', color: 'var(--color-paper-muted)' }}>Notes · your comments: Claude's answers to the person's comments on a page, on the page itself. A top-level artboard named Notes · your comments, holding one NotesBoard, left of the page's first canonical board at left -640, top 0, deleted once every comment on the page is resolved. Its kicker is the page's name and the date. Its entries are NotesEntry instances, one per comment, each named Entry · its subject: the person's words in short, what changed, opening In place. or Proposed., and the board to look at.</div>
    </div>
    <div layer-name="Props" style={{ display: 'flex', flexDirection: 'column', gap: 6, width: 340, flexShrink: 0, paddingBottom: 2 }}>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '12px', lineHeight: '16px', fontWeight: 500, color: 'var(--color-paper-ink)' }}>Props and slots</div>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '11px', lineHeight: '18px', whiteSpace: 'pre-wrap', color: 'var(--color-paper-muted)' }}>NotesBoard: kicker · children, its entries<br />NotesEntry: quote · changed · lookAt</div>
    </div>
  </div>
  <div layer-name="States" style={{ display: 'flex', alignItems: 'start', gap: 64 }}>
    <div layer-name="Board" style={{ display: 'flex', flexDirection: 'column', gap: 16, padding: 32, borderRadius: 12, backgroundColor: 'var(--color-paper-page)' }}>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>NotesBoard · two entries, on the canvas</div>
      <NotesBoard kicker="3 · Editor · 17 Dec">
        <NotesEntry key="in-place" layer-name="Entry · in place" quote="“We don't need a little footer line like this.”" changed="In place. The footer line on the empty page is gone." lookAt="9.1.1 · Empty list · first run" />
        <NotesEntry key="proposed" layer-name="Entry · proposed" quote="“The person's words, in short.”" changed="Proposed. What changed, and where it waits for the person's call." lookAt="Proposal · its card's name" />
      </NotesBoard>
    </div>
    <div layer-name="Entry" style={{ display: 'flex', flexDirection: 'column', gap: 16, width: 384, flexShrink: 0, paddingTop: 32 }}>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>NotesEntry · one comment</div>
      <NotesEntry layer-name="Entry · in place" />
    </div>
  </div>
</div>
```

## A page's notes board

Written with `write_jsx` into the page's root, with its first entry. Each further entry is `notes-entry.md`'s entry block.

```jsx
import NotesBoard from 'paper:components/{{NOTES_BOARD_ID}}';
import NotesEntry from 'paper:components/{{NOTES_ENTRY_ID}}';

<div layer-name="Notes · your comments" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, display: 'flex', flexDirection: 'column', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-tile)' }}>
  <NotesBoard kicker="{{PAGE_NAME}} · {{DATE}}">
    <NotesEntry key="{{SUBJECT}}" layer-name="Entry · {{SUBJECT}}" quote="“{{THEIR_WORDS}}”" changed="{{WHAT_CHANGED}}" lookAt="{{LOOK_AT}}" />
  </NotesBoard>
</div>
```
