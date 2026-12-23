# theme.md

Copy each block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says. Three blocks: the component, its board on Furniture, and a card.

## The component

Written once per file with `write_jsx_component`.

```tsx
/** File furniture, never used in a design. A theme card in a page's Proposed band: the header over several decisions on one subject. Placed as the one instance in a top-level artboard named for the theme, as wide as the row of its decisions' cards and the 480px gaps between them, 200px above them. It has no call: each decision under it has its own card and square. Notes holds the notes that have something, one group per note (Decided, Open, Lean, Elsewhere), each 560px wide. */
export default function Theme({
  kicker = 'Theme · 3 proposals',
  title = 'One subject, three decisions',
  about = 'What the theme is about, and why its decisions sit together.',
  lookAtLead = 'Look at the three proposals below,',
  lookAt = 'left to right: the first, the second and the third. Each is its own call, set on its square.',
  notes,
  style,
}: {
  /** Theme · 3 proposals, or decisions when a choice is among them. */
  kicker?: string;
  title?: string;
  about?: string;
  /** The bold opening of the look-at line: Look at the three proposals below, */
  lookAtLead?: string;
  /** The rest of the look-at line: the decisions, left to right. */
  lookAt?: string;
  /** One group per note, each a Label over its Line or Lines. */
  notes?: JSX.Element[];
  style?: React.CSSProperties;
}) {
  return (
    <div
      layer-name="Theme"
      style={{
        position: 'relative',
        display: 'flex',
        flexDirection: 'column',
        width: 4960,
        height: 'fit-content',
        paddingTop: 20,
        boxSizing: 'border-box',
        overflowWrap: 'anywhere',
        fontSynthesis: 'none',
        WebkitFontSmoothing: 'antialiased',
        MozOsxFontSmoothing: 'grayscale',
        backgroundColor: 'var(--color-paper-frame)',
        ...style,
      }}
    >
      <div layer-name="Rule" style={{ alignSelf: 'center', width: 'calc(100% - 128px)', height: 12, flexShrink: 0, backgroundColor: 'var(--color-paper-ink)' }} />
      <div layer-name="Heading" style={{ display: 'flex', flexDirection: 'column', gap: 20, maxWidth: 2400, paddingBlock: 48, paddingInline: 64, boxSizing: 'border-box' }}>
        <div layer-name="Kicker" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '24px', lineHeight: '32px', letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>{kicker}</div>
        <div layer-name="Title" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '96px', lineHeight: '104px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>{title}</div>
        <div layer-name="About" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '26px', lineHeight: '38px', maxWidth: 1300, color: 'var(--color-paper-ink)' }}>{about}</div>
        <div layer-name="Look at" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '26px', lineHeight: '38px', maxWidth: 1300, color: 'var(--color-paper-ink)' }}><span style={{ fontWeight: 600 }}>{lookAtLead}</span> {lookAt}</div>
      </div>
      {notes && notes.length > 0 ? (
        <div layer-name="Notes" style={{ display: 'flex', flexWrap: 'wrap', alignItems: 'start', columnGap: 64, rowGap: 32, paddingBottom: 64, paddingLeft: 64, boxSizing: 'border-box' }}>
          {notes}
        </div>
      ) : null}
    </div>
  );
}
```

## Its board on Furniture

Written once per file with `write_jsx`, into the Furniture page's root.

```jsx
import Theme from 'paper:components/{{THEME_ID}}';

<div layer-name="Theme card" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, width: 3168, height: 'fit-content', display: 'flex', flexDirection: 'column', gap: 40, paddingTop: 56, paddingInline: 64, paddingBottom: 64, overflow: 'clip', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-tile)' }}>
  <div layer-name="Header" style={{ display: 'flex', alignItems: 'end', gap: 64 }}>
    <div layer-name="About" style={{ display: 'flex', flexDirection: 'column', gap: 10, width: 720, flexShrink: 0 }}>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>Furniture / Theme card</div>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '30px', lineHeight: '36px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>Theme card</div>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '14px', lineHeight: '22px', color: 'var(--color-paper-muted)' }}>A header over several decisions on one subject, in a page's Proposed band. Each is a top-level artboard holding one Theme, as wide as the row of its decisions' cards and the 480px gaps between them, 200px above them; its ink band runs 64px in from each side. It has no call and counts nothing: each decision under it has its own card and square. The kicker, title, about and look-at lines are props. Notes takes Decided, Open, Lean and Elsewhere, each a Label over its Line or Lines.</div>
    </div>
    <div layer-name="Props" style={{ display: 'flex', flexDirection: 'column', gap: 6, width: 520, flexShrink: 0, paddingBottom: 2 }}>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '12px', lineHeight: '16px', fontWeight: 500, color: 'var(--color-paper-ink)' }}>Props and slots</div>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '11px', lineHeight: '18px', whiteSpace: 'pre-wrap', color: 'var(--color-paper-muted)' }}>Props: kicker · title · about · lookAtLead · lookAt<br />Slots: notes</div>
    </div>
  </div>
  <div layer-name="Over two decisions" style={{ display: 'flex', flexDirection: 'column', gap: 16 }}>
    <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>Over two decisions · the notes that have something</div>
    <Theme kicker="Theme · 2 proposals" title="One subject, two decisions" about="What the theme is about: the subject its decisions share, and where it came from." lookAtLead="Look at the two proposals below," lookAt="left to right: the first and the second. Each is its own call, set on its square." notes={[
      <div key="decided" layer-name="Decided" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Decided</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>What's already decided across the subject.</div>
      </div>,
      <div key="open" layer-name="Open" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Open</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>What's still open.</div>
      </div>,
      <div key="lean" layer-name="Lean" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Lean</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>Claude's lean across the decisions.</div>
      </div>,
      <div key="elsewhere" layer-name="Elsewhere" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Elsewhere</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>What of the subject sits on other pages.</div>
      </div>
    ]} style={{ width: 3040 }} />
  </div>
</div>
```

## A card

Written with `write_jsx` into the page's root, one per theme, above its decisions' cards.

```jsx
import Theme from 'paper:components/{{THEME_ID}}';

<div layer-name="Theme · {{SUBJECT_SHORT}}" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, display: 'flex', flexDirection: 'column', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-frame)' }}>
  <Theme kicker="Theme · {{COUNT}} {{DECISIONS}}" title="{{SUBJECT}}" about="{{ABOUT}}" lookAtLead="Look at the {{COUNT_WORD}} {{DECISIONS}} below," lookAt="left to right: {{LOOK_AT}}. Each is its own call, set on its square." notes={[
    <div key="decided" layer-name="Decided" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Decided</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{DECIDED}}</div>
    </div>,
    <div key="open" layer-name="Open" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Open</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{OPEN}}</div>
    </div>,
    <div key="lean" layer-name="Lean" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Lean</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{LEAN}}</div>
    </div>,
    <div key="elsewhere" layer-name="Elsewhere" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Elsewhere</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{ELSEWHERE}}</div>
    </div>
  ]} style={{ width: {{THEME_WIDTH}} }} />
</div>
```
