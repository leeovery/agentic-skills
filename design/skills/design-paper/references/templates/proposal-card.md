# proposal-card.md

Copy the block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says.

```jsx
import Call from 'paper:components/{{CALL_ID}}';

<div layer-name="Proposal · {{SHORT_NAME}}" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, width: {{CARD_WIDTH}}, height: 'fit-content', display: 'flex', flexDirection: 'column', overflow: 'clip', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-frame)' }}>
  <div layer-name="Header" style={{ display: 'flex', flexDirection: 'column', gap: 20, flexShrink: 0, paddingTop: 64, paddingRight: 224, paddingBottom: 48, paddingLeft: 64 }}>
    <div layer-name="Kicker" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '24px', lineHeight: '32px', letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Proposal</div>
    <div layer-name="Title" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '72px', lineHeight: '80px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>{{TITLE}}</div>
    <div layer-name="Yes means" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '26px', lineHeight: '38px', maxWidth: 1100, color: 'var(--color-paper-ink)' }}><span style={{ fontWeight: 600 }}>{{YES_LEAD}}</span> {{YES_MEANS}}</div>
  </div>
  <Call layer-name="Your call" style={{ position: 'absolute', top: 64, right: 64 }} />
  <div layer-name="Notes" style={{ display: 'flex', paddingBottom: 64, paddingInline: 64 }}>
    <div layer-name="Grid" style={{ display: 'flex', flexWrap: 'wrap', columnGap: 64, rowGap: 32, width: '100%', paddingTop: 40, borderTopWidth: 1, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-edge)' }}>
      <div layer-name="Decided" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Decided</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{DECIDED}}</div>
      </div>
      <div layer-name="Shows" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Shows</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{SHOWS}}</div>
      </div>
      <div layer-name="Same" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Same</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{SAME}}</div>
      </div>
      <div layer-name="Lean" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Lean</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{LEAN}}</div>
      </div>
    </div>
  </div>
  <div layer-name="Heads" style={{ display: 'flex', gap: 160 }}>
    <div layer-name="Head · {{STATE_1_SHORT}}" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: {{BOARD_1_WIDTH}}, flexShrink: 0, paddingTop: 32, paddingBottom: 56, paddingInline: 64, borderTopWidth: 2, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-ink)' }}>
      <div layer-name="State" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '32px', lineHeight: '40px', fontWeight: 500, letterSpacing: '-0.02em', color: 'var(--color-paper-ink)' }}>{{STATE_1_LINE}}</div>
      <div layer-name="What it is" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{STATE_1_WHAT}}</div>
    </div>
    <div layer-name="Head · {{STATE_2_SHORT}}" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: {{BOARD_2_WIDTH}}, flexShrink: 0, paddingTop: 32, paddingBottom: 56, paddingInline: 64, borderTopWidth: 2, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-ink)' }}>
      <div layer-name="State" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '32px', lineHeight: '40px', fontWeight: 500, letterSpacing: '-0.02em', color: 'var(--color-paper-ink)' }}>{{STATE_2_LINE}}</div>
      <div layer-name="What it is" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{STATE_2_WHAT}}</div>
    </div>
  </div>
</div>
```
