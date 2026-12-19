# theme-card.md

Copy the block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says.

```jsx
<div layer-name="Theme · {{SUBJECT_SHORT}}" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, width: {{THEME_WIDTH}}, height: 'fit-content', display: 'flex', flexDirection: 'column', paddingTop: 20, overflow: 'clip', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-frame)' }}>
  <div layer-name="Rule" style={{ alignSelf: 'center', width: {{RULE_WIDTH}}, height: 12, flexShrink: 0, backgroundColor: 'var(--color-paper-ink)' }} />
  <div layer-name="Heading" style={{ display: 'flex', flexDirection: 'column', gap: 20, maxWidth: 2400, paddingBlock: 48, paddingInline: 64 }}>
    <div layer-name="Kicker" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '24px', lineHeight: '32px', letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Theme · {{COUNT}} {{DECISIONS}}</div>
    <div layer-name="Title" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '96px', lineHeight: '104px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>{{SUBJECT}}</div>
    <div layer-name="About" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '26px', lineHeight: '38px', maxWidth: 1300, color: 'var(--color-paper-ink)' }}>{{ABOUT}}</div>
    <div layer-name="Look at" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '26px', lineHeight: '38px', maxWidth: 1300, color: 'var(--color-paper-ink)' }}><span style={{ fontWeight: 600 }}>Look at the {{COUNT_WORD}} {{DECISIONS}} below,</span> left to right: {{LOOK_AT}}. Each is its own call, set on its square.</div>
  </div>
  <div layer-name="Notes" style={{ display: 'flex', flexWrap: 'wrap', columnGap: 64, rowGap: 32, paddingBottom: 64, paddingLeft: 64 }}>
    <div layer-name="Decided" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Decided</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{DECIDED}}</div>
    </div>
    <div layer-name="Open" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Open</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{OPEN}}</div>
    </div>
    <div layer-name="Lean" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Lean</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{LEAN}}</div>
    </div>
    <div layer-name="Elsewhere" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Elsewhere</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{ELSEWHERE}}</div>
    </div>
  </div>
</div>
```
