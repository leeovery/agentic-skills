# choice.md

Copy each block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says. Three blocks: the component, its board on Furniture, and a card.

## The component

Written once per file with `write_jsx_component`, after Pick.

```tsx
import Pick from 'paper:components/{{PICK_ID}}';

/** File furniture, never used in a design. A choice card in a page's Proposed band: options of one thing, pick one. Placed as the one instance in a top-level artboard named for the card, as wide as its options' boards and the 160px gaps between them, 200px above them. The square for the person's pick fills Your call: a Pick named "Your call", absolute, 64px from the card's top and right. Notes fills the row under the hairline, one group per note (Decided, Then, Lean), 560px wide or 1184px for a long one. Heads fills the card's foot, one head per option: its big letter, its name, Claude's lean as a pill beside the name it leans to, and a line on what it is. */
export default function Choice({
  title = 'Where the picture goes',
  pickLead = 'Pick A or B.',
  pickMeans = 'Your pick replaces 4.02; the other goes to Archive.',
  yourCall = <Pick layer-name="Your call" style={{ position: 'absolute', top: 64, right: 64 }} />,
  notes,
  heads,
  style,
}: {
  title?: string;
  /** The bold opening of the pick line: Pick A or B., or Pick A, B or C. */
  pickLead?: string;
  /** The rest of the pick line: what the pick replaces and where the other option goes. */
  pickMeans?: string;
  /** The square for the person's pick: a Pick named Your call, absolute, top 64, right 64. */
  yourCall?: JSX.Element;
  /** One group per note, each a Label over its Line. */
  notes?: JSX.Element[];
  /** One head per option, each as wide as its board. */
  heads?: JSX.Element[];
  style?: React.CSSProperties;
}) {
  return (
    <div
      layer-name="Choice"
      style={{
        position: 'relative',
        display: 'flex',
        flexDirection: 'column',
        width: 3040,
        height: 'fit-content',
        boxSizing: 'border-box',
        overflow: 'clip',
        overflowWrap: 'anywhere',
        fontSize: '12px',
        lineHeight: '16px',
        fontSynthesis: 'none',
        WebkitFontSmoothing: 'antialiased',
        MozOsxFontSmoothing: 'grayscale',
        backgroundColor: 'var(--color-paper-frame)',
        ...style,
      }}
    >
      <div layer-name="Header" style={{ position: 'relative', display: 'flex', flexDirection: 'column', gap: 20, flexShrink: 0, paddingTop: 64, paddingRight: 224, paddingBottom: 48, paddingLeft: 64, boxSizing: 'border-box' }}>
        <div layer-name="Kicker" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '24px', lineHeight: '32px', letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-ink)' }}>Choice · pick one</div>
        <div layer-name="Title" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '72px', lineHeight: '80px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>{title}</div>
        <div layer-name="Pick means" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '26px', lineHeight: '38px', maxWidth: 1400, color: 'var(--color-paper-ink)' }}><span style={{ fontWeight: 600 }}>{pickLead}</span> {pickMeans}</div>
      </div>
      {yourCall}
      {notes && notes.length > 0 ? (
        <div layer-name="Notes" style={{ position: 'relative', display: 'flex', paddingBottom: 64, paddingInline: 64, boxSizing: 'border-box' }}>
          <div layer-name="Grid" style={{ display: 'flex', flexWrap: 'wrap', columnGap: 64, rowGap: 32, width: '100%', paddingTop: 40, borderTopWidth: 1, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-edge)', boxSizing: 'border-box' }}>
            {notes}
          </div>
        </div>
      ) : null}
      {heads && heads.length > 0 ? (
        <div layer-name="Heads" style={{ position: 'relative', display: 'flex', gap: 160, boxSizing: 'border-box' }}>
          {heads}
        </div>
      ) : null}
    </div>
  );
}
```

## Its board on Furniture

Written once per file with `write_jsx`, into the Furniture page's root.

```jsx
import Choice from 'paper:components/{{CHOICE_ID}}';
import Pick from 'paper:components/{{PICK_ID}}';

<div layer-name="Choice card" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, width: 3168, height: 'fit-content', display: 'flex', flexDirection: 'column', gap: 40, paddingTop: 56, paddingInline: 64, paddingBottom: 64, overflow: 'clip', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-tile)' }}>
  <div layer-name="Header" style={{ display: 'flex', alignItems: 'end', gap: 64 }}>
    <div layer-name="About" style={{ display: 'flex', flexDirection: 'column', gap: 10, width: 720, flexShrink: 0 }}>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>Furniture / Choice card</div>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '30px', lineHeight: '36px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>Choice card</div>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '14px', lineHeight: '22px', color: 'var(--color-paper-muted)' }}>Options of one thing, pick one, in a page's Proposed band. Each card is a top-level artboard holding one Choice, as wide as its options' boards and the 160px gaps between them, 200px above them. The ink kicker, the big letters and the Pick tell it from a proposal. The title and pick line are props. Its Pick fills Your call, absolute at top 64, right 64, named "Your call". Notes takes Decided, Then and Lean. Heads takes one head per option: its letter, its name, Claude's lean as a pill beside the name it leans to, and a line on what it is.</div>
    </div>
    <div layer-name="Props" style={{ display: 'flex', flexDirection: 'column', gap: 6, width: 520, flexShrink: 0, paddingBottom: 2 }}>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '12px', lineHeight: '16px', fontWeight: 500, color: 'var(--color-paper-ink)' }}>Props and slots</div>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '11px', lineHeight: '18px', whiteSpace: 'pre-wrap', color: 'var(--color-paper-muted)' }}>Props: title · pickLead · pickMeans<br />Slots: yourCall, a Pick · notes · heads</div>
    </div>
  </div>
  <div layer-name="Two options" style={{ display: 'flex', flexDirection: 'column', gap: 16 }}>
    <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>Two options · notes, a head per option, the lean on A · Waiting</div>
    <Choice title="Where the picture goes" pickLead="Pick A or B." pickMeans="Your pick replaces 4.02; the other goes to Archive." yourCall={<Pick layer-name="Pick" style={{ position: 'absolute', top: 64, right: 64 }} />} notes={[
      <div key="decided" layer-name="Decided" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Decided</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>What's already decided that both options carry out.</div>
      </div>,
      <div key="then" layer-name="Then" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Then</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>What follows the pick.</div>
      </div>,
      <div key="lean" layer-name="Lean" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Lean</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>Claude leans to A, and why.</div>
      </div>
    ]} heads={[
      <div key="head-a" layer-name="Head · A" style={{ display: 'flex', alignItems: 'center', gap: 32, width: 1440, flexShrink: 0, paddingTop: 32, paddingBottom: 48, paddingInline: 64, borderTopWidth: 2, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-ink)' }}>
        <div layer-name="Letter" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '144px', lineHeight: '136px', letterSpacing: '-0.04em', flexShrink: 0, color: 'var(--color-paper-ink)' }}>A</div>
        <div layer-name="Option" style={{ display: 'flex', flexDirection: 'column', gap: 10 }}>
          <div layer-name="Name row" style={{ display: 'flex', alignItems: 'center', gap: 20 }}>
            <div layer-name="Name" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '44px', lineHeight: '52px', fontWeight: 500, letterSpacing: '-0.02em', color: 'var(--color-paper-ink)' }}>Alone</div>
            <div layer-name="Lean" style={{ paddingBlock: 6, paddingInline: 16, borderRadius: 9999, whiteSpace: 'nowrap', backgroundColor: 'var(--color-paper-ink)' }}>
              <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '20px', lineHeight: '28px', letterSpacing: '0.04em', textTransform: 'uppercase', whiteSpace: 'pre', color: 'var(--color-paper-tile)' }}>Claude's lean</div>
            </div>
          </div>
          <div layer-name="What it is" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', maxWidth: 900, color: 'var(--color-paper-ink)' }}>What option A is, in a line.</div>
        </div>
      </div>,
      <div key="head-b" layer-name="Head · B" style={{ display: 'flex', alignItems: 'center', gap: 32, width: 1440, flexShrink: 0, paddingTop: 32, paddingBottom: 48, paddingInline: 64, borderTopWidth: 2, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-ink)' }}>
        <div layer-name="Letter" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '144px', lineHeight: '136px', letterSpacing: '-0.04em', flexShrink: 0, color: 'var(--color-paper-ink)' }}>B</div>
        <div layer-name="Option" style={{ display: 'flex', flexDirection: 'column', gap: 10 }}>
          <div layer-name="Name row" style={{ display: 'flex', alignItems: 'center', gap: 20 }}>
            <div layer-name="Name" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '44px', lineHeight: '52px', fontWeight: 500, letterSpacing: '-0.02em', color: 'var(--color-paper-ink)' }}>Beside it</div>
          </div>
          <div layer-name="What it is" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', maxWidth: 900, color: 'var(--color-paper-ink)' }}>What option B is, in a line.</div>
        </div>
      </div>
    ]} />
  </div>
</div>
```

## A card

Written with `write_jsx` into the page's root, one per choice.

```jsx
import Choice from 'paper:components/{{CHOICE_ID}}';
import Pick from 'paper:components/{{PICK_ID}}';

<div layer-name="Choice · {{SHORT_NAME}}" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, display: 'flex', flexDirection: 'column', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-frame)' }}>
  <Choice title="{{TITLE}}" pickLead="{{PICK_LEAD}}" pickMeans="{{PICK_MEANS}}" yourCall={<Pick layer-name="Your call" style={{ position: 'absolute', top: 64, right: 64 }} />} notes={[
    <div key="decided" layer-name="Decided" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Decided</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{DECIDED}}</div>
    </div>,
    <div key="then" layer-name="Then" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Then</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{THEN}}</div>
    </div>,
    <div key="lean" layer-name="Lean" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Lean</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{LEAN}}</div>
    </div>
  ]} heads={[
    <div key="head-a" layer-name="Head · A" style={{ display: 'flex', alignItems: 'center', gap: 32, width: {{BOARD_WIDTH}}, flexShrink: 0, paddingTop: 32, paddingBottom: 48, paddingInline: 64, borderTopWidth: 2, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-ink)' }}>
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
    </div>,
    <div key="head-b" layer-name="Head · B" style={{ display: 'flex', alignItems: 'center', gap: 32, width: {{BOARD_WIDTH}}, flexShrink: 0, paddingTop: 32, paddingBottom: 48, paddingInline: 64, borderTopWidth: 2, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-ink)' }}>
      <div layer-name="Letter" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '144px', lineHeight: '136px', letterSpacing: '-0.04em', flexShrink: 0, color: 'var(--color-paper-ink)' }}>B</div>
      <div layer-name="Option" style={{ display: 'flex', flexDirection: 'column', gap: 10 }}>
        <div layer-name="Name row" style={{ display: 'flex', alignItems: 'center', gap: 20 }}>
          <div layer-name="Name" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '44px', lineHeight: '52px', fontWeight: 500, letterSpacing: '-0.02em', color: 'var(--color-paper-ink)' }}>{{OPTION_B_NAME}}</div>
        </div>
        <div layer-name="What it is" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', maxWidth: 900, color: 'var(--color-paper-ink)' }}>{{WHAT_B_IS}}</div>
      </div>
    </div>
  ]} style={{ width: {{CARD_WIDTH}} }} />
</div>
```
