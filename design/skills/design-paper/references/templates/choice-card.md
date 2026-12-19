# choice-card.md

Copy the block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says.

```jsx
import Pick from 'paper:components/{{PICK_ID}}';

<div layer-name="Choice · {{SHORT_NAME}}" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, width: {{CARD_WIDTH}}, height: 'fit-content', display: 'flex', flexDirection: 'column', overflow: 'clip', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-frame)' }}>
  <div layer-name="Header" style={{ display: 'flex', flexDirection: 'column', gap: 20, flexShrink: 0, paddingTop: 64, paddingRight: 224, paddingBottom: 48, paddingLeft: 64 }}>
    <div layer-name="Kicker" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '24px', lineHeight: '32px', letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-ink)' }}>Choice · pick one</div>
    <div layer-name="Title" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '72px', lineHeight: '80px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>{{TITLE}}</div>
    <div layer-name="Pick means" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '26px', lineHeight: '38px', maxWidth: 1400, color: 'var(--color-paper-ink)' }}><span style={{ fontWeight: 600 }}>Pick A or B.</span> {{PICK_MEANS}}</div>
  </div>
  <Pick layer-name="Your call" style={{ position: 'absolute', top: 64, right: 64 }} />
  <div layer-name="Notes" style={{ display: 'flex', paddingBottom: 64, paddingInline: 64 }}>
    <div layer-name="Grid" style={{ display: 'flex', flexWrap: 'wrap', columnGap: 64, rowGap: 32, width: '100%', paddingTop: 40, borderTopWidth: 1, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-edge)' }}>
      <div layer-name="Decided" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Decided</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{DECIDED}}</div>
      </div>
      <div layer-name="Then" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Then</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{THEN}}</div>
      </div>
      <div layer-name="Lean" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Lean</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{LEAN}}</div>
      </div>
    </div>
  </div>
  <div layer-name="Heads" style={{ display: 'flex', gap: 160 }}>
    <div layer-name="Head · A" style={{ display: 'flex', alignItems: 'center', gap: 32, width: {{BOARD_WIDTH}}, flexShrink: 0, paddingTop: 32, paddingBottom: 48, paddingInline: 64, borderTopWidth: 2, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-ink)' }}>
      <div layer-name="Letter" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '144px', lineHeight: '136px', letterSpacing: '-0.04em', flexShrink: 0, color: 'var(--color-paper-ink)' }}>A</div>
      <div layer-name="Option" style={{ display: 'flex', flexDirection: 'column', gap: 10 }}>
        <div layer-name="Name row" style={{ display: 'flex', alignItems: 'center', gap: 20 }}>
          <div layer-name="Name" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '44px', lineHeight: '52px', fontWeight: 500, letterSpacing: '-0.02em', color: 'var(--color-paper-ink)' }}>{{OPTION_A_NAME}}</div>
          <div layer-name="Lean" style={{ paddingBlock: 6, paddingInline: 16, borderRadius: 9999, whiteSpace: 'nowrap', backgroundColor: 'var(--color-paper-ink)' }}>
            <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '20px', lineHeight: '28px', letterSpacing: '0.04em', textTransform: 'uppercase', whiteSpace: 'pre', color: 'var(--color-paper-tile)' }}>Claude's lean</div>
          </div>
        </div>
        <div layer-name="What it is" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', maxWidth: 900, color: 'var(--color-paper-ink)' }}>{{WHAT_A_IS}}</div>
      </div>
    </div>
    <div layer-name="Head · B" style={{ display: 'flex', alignItems: 'center', gap: 32, width: {{BOARD_WIDTH}}, flexShrink: 0, paddingTop: 32, paddingBottom: 48, paddingInline: 64, borderTopWidth: 2, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-ink)' }}>
      <div layer-name="Letter" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '144px', lineHeight: '136px', letterSpacing: '-0.04em', flexShrink: 0, color: 'var(--color-paper-ink)' }}>B</div>
      <div layer-name="Option" style={{ display: 'flex', flexDirection: 'column', gap: 10 }}>
        <div layer-name="Name row" style={{ display: 'flex', alignItems: 'center', gap: 20 }}>
          <div layer-name="Name" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '44px', lineHeight: '52px', fontWeight: 500, letterSpacing: '-0.02em', color: 'var(--color-paper-ink)' }}>{{OPTION_B_NAME}}</div>
        </div>
        <div layer-name="What it is" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', maxWidth: 900, color: 'var(--color-paper-ink)' }}>{{WHAT_B_IS}}</div>
      </div>
    </div>
  </div>
</div>
```
