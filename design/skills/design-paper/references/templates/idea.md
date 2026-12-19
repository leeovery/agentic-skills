# idea.md

Copy each block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says. Four blocks: the component, its board on Furniture, the Ideas page's first board, and a card.

## The component

Written once per file with `write_jsx_component`, after Verdict.

```tsx
import Verdict from 'paper:components/{{VERDICT_ID}}';

/** File furniture, never used in a design. An idea card on the Ideas page: a feature not yet agreed, written in words, which the person and Claude talk through before any design. Placed as the one instance in a top-level artboard named for the idea; any drawings already made for it are parked 200px below it. The square for the person's call fills Your call: a Verdict named "Your call", absolute, 64px from the card's top and right, set to V1, V2 or Drop once the idea is talked through. Why, Touches and Question sit under the hairline, 560px each, Question only when the project's record has one. Notes adds any other note after them, one group per note, each a Label over its Line. */
export default function Idea({
  title = 'Comments on a version',
  what = 'A person leaves a comment on any part of a version, for whoever edits it next.',
  why = 'Reviews happen outside the product today, in chat and email, and get lost.',
  touches = '3 · Editor, 4 · Authoring',
  question = '',
  yourCall = <Verdict layer-name="Your call" style={{ position: 'absolute', top: 64, right: 64 }} />,
  notes,
  style,
}: {
  title?: string;
  /** What the feature is, in a line or two. */
  what?: string;
  /** Why it would be worth having. */
  why?: string;
  /** The pages it would touch, by name. */
  touches?: string;
  /** Its open question's id in the project's record. Left empty when there is none, and the note goes. */
  question?: string;
  /** The square for the person's call: a Verdict named Your call, absolute, top 64, right 64. */
  yourCall?: JSX.Element;
  /** Any other note, one group per note, each a Label over its Line. */
  notes?: JSX.Element[];
  style?: React.CSSProperties;
}) {
  return (
    <div
      layer-name="Idea"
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
        <div layer-name="Kicker" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '24px', lineHeight: '32px', letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Idea</div>
        <div layer-name="Title" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '72px', lineHeight: '80px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>{title}</div>
        <div layer-name="What" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '26px', lineHeight: '38px', maxWidth: 1100, color: 'var(--color-paper-ink)' }}>{what}</div>
      </div>
      {yourCall}
      <div layer-name="Notes" style={{ position: 'relative', display: 'flex', paddingBottom: 64, paddingInline: 64, boxSizing: 'border-box' }}>
        <div layer-name="Grid" style={{ display: 'flex', flexWrap: 'wrap', columnGap: 64, rowGap: 32, width: '100%', paddingTop: 40, borderTopWidth: 1, borderTopStyle: 'solid', borderTopColor: 'var(--color-paper-edge)', boxSizing: 'border-box' }}>
          <div layer-name="Why" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
            <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Why</div>
            <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{why}</div>
          </div>
          <div layer-name="Touches" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
            <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Touches</div>
            <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{touches}</div>
          </div>
          {question ? (
            <div layer-name="Question" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
              <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Question</div>
              <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{question}</div>
            </div>
          ) : null}
          {notes}
        </div>
      </div>
    </div>
  );
}
```

## Its board on Furniture

Written once per file with `write_jsx`, into the Furniture page's root.

```jsx
import Idea from 'paper:components/{{IDEA_ID}}';
import Verdict from 'paper:components/{{VERDICT_ID}}';

<div layer-name="Idea card" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, width: 3168, height: 'fit-content', display: 'flex', flexDirection: 'column', gap: 40, paddingTop: 56, paddingInline: 64, paddingBottom: 64, overflow: 'clip', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-tile)' }}>
  <div layer-name="Header" style={{ display: 'flex', alignItems: 'end', gap: 64 }}>
    <div layer-name="About" style={{ display: 'flex', flexDirection: 'column', gap: 10, width: 720, flexShrink: 0 }}>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>Furniture / Idea card</div>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '30px', lineHeight: '36px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>Idea card</div>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '14px', lineHeight: '22px', color: 'var(--color-paper-muted)' }}>A feature not yet agreed, on the Ideas page, written in words for the person and Claude to talk through before any design. Each card is a top-level artboard holding one Idea; any drawings already made for it are parked 200px below it. The kicker is fixed. The title, what it is, why, the pages it would touch and its open question in the project's record are props, the question left out when there is none. Its Verdict fills Your call, absolute at top 64, right 64, named "Your call", set to V1, V2 or Drop once the idea is talked through. Notes takes any other note after Why, Touches and Question, each a Label over its Line.</div>
    </div>
    <div layer-name="Props" style={{ display: 'flex', flexDirection: 'column', gap: 6, width: 520, flexShrink: 0, paddingBottom: 2 }}>
      <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '12px', lineHeight: '16px', fontWeight: 500, color: 'var(--color-paper-ink)' }}>Props and slots</div>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '11px', lineHeight: '18px', whiteSpace: 'pre-wrap', color: 'var(--color-paper-muted)' }}>Props: title · what · why · touches · question<br />Slots: yourCall, a Verdict · notes</div>
    </div>
  </div>
  <div layer-name="States" style={{ display: 'flex', alignItems: 'start', gap: 160 }}>
    <div layer-name="With a question" style={{ display: 'flex', flexDirection: 'column', gap: 16, width: 1440, flexShrink: 0 }}>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>A question in the record · Waiting</div>
      <Idea title="Comments on a version" what="A person leaves a comment on any part of a version, for whoever edits it next." why="Reviews happen outside the product today, in chat and email, and get lost." touches="3 · Editor, 4 · Authoring" question="Q14" yourCall={<Verdict layer-name="Verdict" style={{ position: 'absolute', top: 64, right: 64 }} />} />
    </div>
    <div layer-name="Kept for V2" style={{ display: 'flex', flexDirection: 'column', gap: 16, width: 1440, flexShrink: 0 }}>
      <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>No question, a note · V2</div>
      <Idea title="Saved views" what="A person saves a filtered list under a name, and comes back to it from the sidebar." why="The same filters get set again every morning." touches="2 · Templates, 8 · Across the app" yourCall={<Verdict layer-name="Verdict" verdict="V2" style={{ position: 'absolute', top: 64, right: 64 }} />} notes={[
        <div key="drawings" layer-name="Drawings" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
          <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>Drawings</div>
          <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>Two below, from an early sketch of the sidebar.</div>
        </div>
      ]} />
    </div>
  </div>
</div>
```

## The Ideas page's first board

Written once per file with `write_jsx`, into the Ideas page's root, at `left: 0`, `top: 0`.

```jsx
<div layer-name="Feature ideas" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, width: 1440, height: 'fit-content', display: 'flex', flexDirection: 'column', gap: 40, paddingTop: 56, paddingInline: 64, paddingBottom: 64, overflow: 'clip', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-tile)' }}>
  <div layer-name="About" style={{ display: 'flex', flexDirection: 'column', gap: 10, width: 720, flexShrink: 0 }}>
    <div style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '12px', lineHeight: '16px', color: 'var(--color-paper-muted)' }}>Ideas · features not yet agreed</div>
    <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '30px', lineHeight: '36px', fontWeight: 600, letterSpacing: '-0.035em', color: 'var(--color-paper-ink)' }}>Feature ideas</div>
    <div style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '14px', lineHeight: '22px', color: 'var(--color-paper-muted)' }}>Features not yet agreed, a card each, in words: what it is, why, which pages it would touch, and its open question in the project's record. The person and Claude talk each one through before any design. Drawings already made for an idea are parked under its card. Once it's talked through, the person makes the call on its square: V1 builds it now, its design going to the right page's Proposed band as proposals; V2 keeps it here for later; Drop sends it to Archive. The page has no bands, and its name counts the ideas waiting.</div>
  </div>
</div>
```

## A card

Written with `write_jsx` into the Ideas page's root, one per idea.

```jsx
import Idea from 'paper:components/{{IDEA_ID}}';
import Verdict from 'paper:components/{{VERDICT_ID}}';

<div layer-name="Idea · {{SHORT_NAME}}" style={{ position: 'absolute', left: {{LEFT}}, top: {{TOP}}, display: 'flex', flexDirection: 'column', overflowWrap: 'anywhere', backgroundColor: 'var(--color-paper-frame)' }}>
  <Idea title="{{TITLE}}" what="{{WHAT}}" why="{{WHY}}" touches="{{TOUCHES}}" question="{{QUESTION}}" yourCall={<Verdict layer-name="Your call" style={{ position: 'absolute', top: 64, right: 64 }} />} notes={[
    <div key="{{NOTE_KEY}}" layer-name="{{NOTE_LABEL}}" style={{ display: 'flex', flexDirection: 'column', gap: 8, width: 560, flexShrink: 0 }}>
      <div layer-name="Label" style={{ fontFamily: 'var(--font-paper-mono)', fontSize: '14px', lineHeight: '20px', fontWeight: 500, letterSpacing: '0.06em', textTransform: 'uppercase', color: 'var(--color-paper-muted)' }}>{{NOTE_LABEL}}</div>
      <div layer-name="Line" style={{ fontFamily: 'var(--font-paper-sans)', fontSize: '18px', lineHeight: '28px', color: 'var(--color-paper-ink-soft)' }}>{{NOTE_LINE}}</div>
    </div>
  ]} />
</div>
```
