# notes-board.md

Copy the block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says.

```jsx
<div layer-name="Notes · your comments" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, width: 480, height: 'fit-content', display: 'flex', flexDirection: 'column', gap: 28, padding: 48, overflow: 'clip', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-tile)' }}>
  <div layer-name="Heading" style={{ display: 'flex', flexDirection: 'column', gap: 10 }}>
    <div layer-name="Kicker" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>{{PAGE_NAME}} · {{DATE}}</div>
    <div layer-name="Title" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '30px', lineHeight: '36px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>Your comments</div>
  </div>
  <div layer-name="Entries" style={{ display: 'flex', flexDirection: 'column', gap: 20 }}>
    <div layer-name="Entry · {{SUBJECT}}" style={{ display: 'flex', flexDirection: 'column', gap: 6, paddingTop: 20, borderTopWidth: 1, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-line)' }}>
      <div layer-name="Quote" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '13px', lineHeight: '20px', fontStyle: 'italic', color: 'var(--color-paper-ink-soft)' }}>“{{THEIR_WORDS}}”</div>
      <div layer-name="Changed" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '13px', lineHeight: '20px', color: 'var(--color-paper-ink)' }}>{{WHAT_CHANGED}}</div>
      <div layer-name="Look at" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>{{LOOK_AT}}</div>
    </div>
  </div>
</div>
```
