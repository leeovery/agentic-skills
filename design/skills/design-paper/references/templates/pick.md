# pick.md

Copy the block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says.

```tsx
function PickMark({ pick }: { pick: string }) {
  if (pick === 'Send back') {
    return (
      <svg layer-name="Mark" width="36" height="36" viewBox="0 0 24 24" fill="none" style={{ flexShrink: 0 }}>
        <path d="M9 14 4 9l5-5M4 9h10.5a5.5 5.5 0 0 1 0 11H11" stroke="var(--color-paper-tile)" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" />
      </svg>
    );
  }
  return (
    <span
      layer-name="Letter"
      style={{
        fontFamily: 'var(--font-paper-sans)',
        fontSize: 38,
        fontWeight: 600,
        lineHeight: '38px',
        letterSpacing: '-0.02em',
        color: 'var(--color-paper-tile)',
        whiteSpace: 'pre',
      }}
    >
      {pick}
    </span>
  );
}

/** File furniture, never used in a design. The person's pick on a choice card in a page's Proposed band: they select the square at the card's top right and set Pick in the right panel. One per choice card, beside its Choice instance in the card's artboard, never in the instance's slot, which can't be clicked into: absolute, 64px from the artboard's top and right, named "Your call". The card is the square's artboard. */
export default function Pick({
  pick = 'Waiting',
}: {
  /** The person's pick on this choice. Waiting until they set it; C and D only where the card has them. */
  pick?: 'Waiting' | 'A' | 'B' | 'C' | 'D' | 'Send back';
}) {
  const waiting = pick === 'Waiting';
  const word = waiting ? 'Your call' : pick === 'Send back' ? 'Send back' : 'Option ' + pick;
  return (
    <div
      layer-name="Your call"
      style={{
        display: 'flex',
        flexDirection: 'column',
        alignItems: 'center',
        gap: 12,
        width: 64,
        boxSizing: 'border-box',
      }}
    >
      <div
        layer-name="Square"
        style={{
          width: 64,
          height: 64,
          flexShrink: 0,
          borderRadius: 10,
          boxSizing: 'border-box',
          display: 'flex',
          alignItems: 'center',
          justifyContent: 'center',
          borderStyle: waiting ? 'dashed' : 'solid',
          borderWidth: 2,
          borderColor: waiting ? 'var(--color-paper-muted)' : 'var(--color-paper-ink)',
          background: waiting ? 'transparent' : 'var(--color-paper-ink)',
        }}
      >
        {waiting ? null : <PickMark pick={pick} />}
      </div>
      <div layer-name="Label" style={{ display: 'flex', flexDirection: 'column', alignItems: 'center', gap: 2 }}>
        <span
          layer-name="Word"
          style={{
            fontFamily: 'var(--font-paper-sans)',
            fontSize: 16,
            fontWeight: waiting ? 500 : 600,
            lineHeight: '20px',
            color: 'var(--color-paper-ink)',
            whiteSpace: 'pre',
            textAlign: 'center',
          }}
        >
          {word}
        </span>
      </div>
    </div>
  );
}
```
