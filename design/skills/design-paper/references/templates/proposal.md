# proposal.md

Copy each block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says. Three blocks: the component, its board on Furniture, and a card.

## The component

Written once per file with `write_jsx_component`, after Call.

```tsx
import Call from 'paper:components/{{CALL_ID}}';

/** File furniture, never used in a design. A proposal card in a page's Proposed band: one design, to take or send back. Placed as the one instance in a top-level artboard named for the card, as wide as its boards and the 160px gaps between them, 200px above them. The square for the person's call fills Your call: a Call named "Your call", absolute, 64px from the card's top and right. Notes fills the row under the hairline, one group per note (Decided, Shows, Same, Lean), 560px wide or 1184px for a long one; a note with nothing to say is left out, and with no notes the row goes. Heads fills the card's foot, one head per board, only where there are two boards or more. */
export default function Proposal({
  kicker = 'Proposal',
  title = 'Pictures in the list',
  yesLead = 'A yes',
  yesMeans = 'puts a picture in each row of the list: this replaces 2.01.',
  yourCall = <Call layer-name="Your call" style={{ position: 'absolute', top: 64, right: 64 }} />,
  notes,
  heads,
  style,
}: {
  /** Proposal, or Proposal · 1 of 4 under a theme. */
  kicker?: string;
  title?: string;
  /** The bold opening of the yes line: A yes, or One design, two states. A yes takes both, */
  yesLead?: string;
  /** The rest of the yes line: what taking it does and which canonical board it replaces. */
  yesMeans?: string;
  /** The square for the person's call: a Call named Your call, absolute, top 64, right 64. */
  yourCall?: JSX.Element;
  /** One group per note, each a Label over its Line. */
  notes?: JSX.Element[];
  /** One head per board, each as wide as its board, for a card over two boards or more. */
  heads?: JSX.Element[];
  style?: React.CSSProperties;
}) {
  return (
    <div
      layer-name="Proposal"
      style={{
        position: 'relative',
        display: 'flex',
        flexDirection: 'column',
        width: 1440,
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
        <div layer-name="Kicker" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '24px', lineHeight: '32px', letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>{kicker}</div>
        <div layer-name="Title" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '72px', lineHeight: '80px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>{title}</div>
        <div layer-name="Yes means" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '26px', lineHeight: '38px', maxWidth: 1100, color: 'var(--color-paper-ink)' }}><span style={{ fontWeight: 600 }}>{yesLead}</span> {yesMeans}</div>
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
import Proposal from 'paper:components/{{PROPOSAL_ID}}';
import Call from 'paper:components/{{CALL_ID}}';

<div layer-name="Proposal card" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, width: 3168, height: 'fit-content', display: 'flex', flexDirection: 'column', gap: 40, paddingTop: 56, paddingInline: 64, paddingBottom: 64, overflow: 'clip', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-tile)' }}>
  <div layer-name="Header" style={{ display: 'flex', alignItems: 'end', gap: 64 }}>
    <div layer-name="About" style={{ display: 'flex', flexDirection: 'column', gap: 10, width: 720, flexShrink: 0 }}>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>Furniture / Proposal card</div>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '30px', lineHeight: '36px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>Proposal card</div>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '14px', lineHeight: '22px', color: 'var(--color-paper-muted)' }}>One design, to take or send back, in a page's Proposed band. Each card is a top-level artboard holding one Proposal, both as wide as its boards and the 160px gaps between them, 200px above them. The kicker, title and yes line are props. Its Call fills Your call, absolute at top 64, right 64, named "Your call". Notes takes one group per note, Decided, Shows, Same and Lean, each a Label over its Line, 560px wide or 1184px for a long one; a note with nothing to say is left out, and with none the row goes. Heads takes one head per board, as wide as its board, for a card over two boards or more.</div>
    </div>
    <div layer-name="Props" style={{ display: 'flex', flexDirection: 'column', gap: 6, width: 520, flexShrink: 0, paddingBottom: 2 }}>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '12px', lineHeight: '16px', fontWeight: 500, color: 'var(--color-paper-ink)' }}>Props and slots</div>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '11px', lineHeight: '18px', whiteSpace: 'pre-wrap', color: 'var(--color-paper-muted)' }}>Props: kicker · title · yesLead · yesMeans<br />Slots: yourCall, a Call · notes · heads</div>
    </div>
  </div>
  <div layer-name="One board" style={{ display: 'flex', flexDirection: 'column', gap: 16 }}>
    <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>One board · notes, no heads · Waiting</div>
    <Proposal kicker="Proposal" title="One design on one board" yesLead="A yes" yesMeans="says what taking it does, and which canonical board it replaces." yourCall={<Call layer-name="Call" style={{ position: 'absolute', top: 64, right: 64 }} />} notes={[
      <div key="decided" layer-name="Decided" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Decided</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>What's already decided that this design carries out.</div>
      </div>,
      <div key="shows" layer-name="Shows" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Shows</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>What the board shows, and on what sample.</div>
      </div>,
      <div key="same" layer-name="Same" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Same</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>What stays as the canonical board has it.</div>
      </div>,
      <div key="lean" layer-name="Lean" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
        <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Lean</div>
        <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>Claude leans to taking it.</div>
      </div>
    ]} />
  </div>
  <div layer-name="Two boards" style={{ display: 'flex', flexDirection: 'column', gap: 16 }}>
    <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>Two boards · one design in two states, a head per board, no notes · Yes</div>
    <Proposal kicker="Proposal · 1 of 2" title="One design in two states" yesLead="One design, two states. A yes takes both," yesMeans="and says what taking it does, and which canonical board it replaces." yourCall={<Call layer-name="Call" call="Yes" style={{ position: 'absolute', top: 64, right: 64 }} />} heads={[
      <div key="head-1" layer-name="Head · state 1" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 1440, height: 'fit-content', flexShrink: 0, paddingTop: 32, paddingBottom: 56, paddingInline: 64, borderTopWidth: 2, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-ink)' }}>
        <div layer-name="State" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '32px', lineHeight: '40px', fontWeight: 500, letterSpacing: '-0.02em', color: 'var(--color-paper-ink)' }}>State 1 of 2 · open</div>
        <div layer-name="What it is" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>What the first board shows.</div>
      </div>,
      <div key="head-2" layer-name="Head · state 2" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 1440, height: 'fit-content', flexShrink: 0, paddingTop: 32, paddingBottom: 56, paddingInline: 64, borderTopWidth: 2, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-ink)' }}>
        <div layer-name="State" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '32px', lineHeight: '40px', fontWeight: 500, letterSpacing: '-0.02em', color: 'var(--color-paper-ink)' }}>State 2 of 2 · closed</div>
        <div layer-name="What it is" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>What the second board shows.</div>
      </div>
    ]} style={{ width: 3040 }} />
  </div>
</div>
```

## A card

Written with `write_jsx` into the page's root, one per proposal.

```jsx
import Proposal from 'paper:components/{{PROPOSAL_ID}}';
import Call from 'paper:components/{{CALL_ID}}';

<div layer-name="Proposal · {{SHORT_NAME}}" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, display: 'flex', flexDirection: 'column', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-frame)' }}>
  <Proposal kicker="{{KICKER}}" title="{{TITLE}}" yesLead="{{YES_LEAD}}" yesMeans="{{YES_MEANS}}" yourCall={<Call layer-name="Your call" style={{ position: 'absolute', top: 64, right: 64 }} />} notes={[
    <div key="decided" layer-name="Decided" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Decided</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{DECIDED}}</div>
    </div>,
    <div key="shows" layer-name="Shows" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Shows</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{SHOWS}}</div>
    </div>,
    <div key="same" layer-name="Same" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Same</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{SAME}}</div>
    </div>,
    <div key="lean" layer-name="Lean" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Lean</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{LEAN}}</div>
    </div>
  ]} heads={[
    <div key="head-1" layer-name="Head · {{STATE_1_SHORT}}" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: {{BOARD_1_WIDTH}}, height: 'fit-content', flexShrink: 0, paddingTop: 32, paddingBottom: 56, paddingInline: 64, borderTopWidth: 2, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-ink)' }}>
      <div layer-name="State" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '32px', lineHeight: '40px', fontWeight: 500, letterSpacing: '-0.02em', color: 'var(--color-paper-ink)' }}>{{STATE_1_LINE}}</div>
      <div layer-name="What it is" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{STATE_1_WHAT}}</div>
    </div>,
    <div key="head-2" layer-name="Head · {{STATE_2_SHORT}}" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: {{BOARD_2_WIDTH}}, height: 'fit-content', flexShrink: 0, paddingTop: 32, paddingBottom: 56, paddingInline: 64, borderTopWidth: 2, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-ink)' }}>
      <div layer-name="State" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '32px', lineHeight: '40px', fontWeight: 500, letterSpacing: '-0.02em', color: 'var(--color-paper-ink)' }}>{{STATE_2_LINE}}</div>
      <div layer-name="What it is" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{STATE_2_WHAT}}</div>
    </div>
  ]} style={{ width: {{CARD_WIDTH}} }} />
</div>
```
