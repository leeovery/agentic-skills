# call-board.md

Copy the block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says.

```jsx
import Call from 'paper:components/{{CALL_ID}}';
import Pick from 'paper:components/{{PICK_ID}}';

<div layer-name="C.00 · Your call" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, width: 1440, height: 'fit-content', display: 'flex', flexDirection: 'column', gap: 40, paddingTop: 56, paddingInline: 64, paddingBottom: 64, overflow: 'clip', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-tile)' }}>
  <div layer-name="Header" style={{ display: 'flex', alignItems: 'end', justifyContent: 'space-between', gap: 64 }}>
    <div layer-name="About" style={{ display: 'flex', flexDirection: 'column', gap: 10, width: 720, flexShrink: 0 }}>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>Components / Your call · file furniture</div>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '30px', lineHeight: '36px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>Your call</div>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '14px', lineHeight: '22px', color: 'var(--color-paper-muted)' }}>File furniture, never used in a design. The square at the top right of every card in a page's Proposed band, where the person gives their call: they select it and set it in the right panel. It waits, dashed, until they do. Call sits on a proposal card and Pick on a choice card, each as a direct child of its card, absolute, 64px from its top and right, named "Your call". A card taken with another card's call has none. Claude reads every call in one pass from the instances named "Your call"; the demos on this board are named Call and Pick, so it skips them.</div>
    </div>
    <div layer-name="Props" style={{ display: 'flex', flexDirection: 'column', gap: 6, width: 340, flexShrink: 0, paddingBottom: 2 }}>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '12px', lineHeight: '16px', fontWeight: 500, color: 'var(--color-paper-ink)' }}>Props</div>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '11px', lineHeight: '18px', whiteSpace: 'pre-wrap', color: 'var(--color-paper-muted)' }}>Call: call Waiting · Yes · No · Send back<br />Pick: pick Waiting · A · B · C · Send back</div>
    </div>
  </div>
  <div layer-name="Call" style={{ display: 'flex', flexDirection: 'column', gap: 16 }}>
    <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>Call · on a proposal card · Waiting · Yes · No · Send back</div>
    <div layer-name="States" style={{ display: 'flex', gap: 24 }}>
      <div layer-name="Waiting" style={{ display: 'flex', alignItems: 'start', justifyContent: 'center', width: 200, height: 220, flexShrink: 0, paddingTop: 48, borderRadius: 12, backgroundColor: 'var(--color-paper-frame)', boxShadow: 'var(--color-paper-line) 0px 0px 0px 1px inset' }}><Call layer-name="Call" /></div>
      <div layer-name="Yes" style={{ display: 'flex', alignItems: 'start', justifyContent: 'center', width: 200, height: 220, flexShrink: 0, paddingTop: 48, borderRadius: 12, backgroundColor: 'var(--color-paper-frame)', boxShadow: 'var(--color-paper-line) 0px 0px 0px 1px inset' }}><Call layer-name="Call" call="Yes" /></div>
      <div layer-name="No" style={{ display: 'flex', alignItems: 'start', justifyContent: 'center', width: 200, height: 220, flexShrink: 0, paddingTop: 48, borderRadius: 12, backgroundColor: 'var(--color-paper-frame)', boxShadow: 'var(--color-paper-line) 0px 0px 0px 1px inset' }}><Call layer-name="Call" call="No" /></div>
      <div layer-name="Send back" style={{ display: 'flex', alignItems: 'start', justifyContent: 'center', width: 200, height: 220, flexShrink: 0, paddingTop: 48, borderRadius: 12, backgroundColor: 'var(--color-paper-frame)', boxShadow: 'var(--color-paper-line) 0px 0px 0px 1px inset' }}><Call layer-name="Call" call="Send back" /></div>
    </div>
  </div>
  <div layer-name="Pick" style={{ display: 'flex', flexDirection: 'column', gap: 16 }}>
    <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>Pick · on a choice card · Waiting · A · B · C · Send back</div>
    <div layer-name="States" style={{ display: 'flex', gap: 24 }}>
      <div layer-name="Waiting" style={{ display: 'flex', alignItems: 'start', justifyContent: 'center', width: 200, height: 220, flexShrink: 0, paddingTop: 48, borderRadius: 12, backgroundColor: 'var(--color-paper-frame)', boxShadow: 'var(--color-paper-line) 0px 0px 0px 1px inset' }}><Pick layer-name="Pick" /></div>
      <div layer-name="A" style={{ display: 'flex', alignItems: 'start', justifyContent: 'center', width: 200, height: 220, flexShrink: 0, paddingTop: 48, borderRadius: 12, backgroundColor: 'var(--color-paper-frame)', boxShadow: 'var(--color-paper-line) 0px 0px 0px 1px inset' }}><Pick layer-name="Pick" pick="A" /></div>
      <div layer-name="B" style={{ display: 'flex', alignItems: 'start', justifyContent: 'center', width: 200, height: 220, flexShrink: 0, paddingTop: 48, borderRadius: 12, backgroundColor: 'var(--color-paper-frame)', boxShadow: 'var(--color-paper-line) 0px 0px 0px 1px inset' }}><Pick layer-name="Pick" pick="B" /></div>
      <div layer-name="C" style={{ display: 'flex', alignItems: 'start', justifyContent: 'center', width: 200, height: 220, flexShrink: 0, paddingTop: 48, borderRadius: 12, backgroundColor: 'var(--color-paper-frame)', boxShadow: 'var(--color-paper-line) 0px 0px 0px 1px inset' }}><Pick layer-name="Pick" pick="C" /></div>
      <div layer-name="Send back" style={{ display: 'flex', alignItems: 'start', justifyContent: 'center', width: 200, height: 220, flexShrink: 0, paddingTop: 48, borderRadius: 12, backgroundColor: 'var(--color-paper-frame)', boxShadow: 'var(--color-paper-line) 0px 0px 0px 1px inset' }}><Pick layer-name="Pick" pick="Send back" /></div>
    </div>
  </div>
</div>
```
