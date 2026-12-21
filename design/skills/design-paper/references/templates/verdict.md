# verdict.md

Copy the block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says.

```tsx
function VerdictMark({ verdict }: { verdict: string }) {
  if (verdict === 'Drop') {
    return (
      <svg layer-name="Mark" width="36" height="36" viewBox="0 0 24 24" fill="none" style={{ flexShrink: 0 }}>
        <path d="M18 6 6 18M6 6l12 12" stroke="var(--color-paper-tile)" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" />
      </svg>
    );
  }
  return (
    <span
      layer-name="Version"
      style={{
        fontFamily: 'var(--font-paper-sans)',
        fontSize: 30,
        fontWeight: 600,
        lineHeight: '30px',
        letterSpacing: '-0.02em',
        color: 'var(--color-paper-tile)',
        whiteSpace: 'pre',
      }}
    >
      {verdict}
    </span>
  );
}

/** File furniture, never used in a design. The person's call on an idea card on the Ideas page, made once the idea is talked through: they select the square at the card's top right and set Verdict in the right panel. One per idea card, beside its Idea instance in the card's artboard, never in the instance's slot, which can't be clicked into: absolute, 64px from the artboard's top and right, named "Your call". The card is the square's artboard. */
export default function Verdict({
  verdict = 'Waiting',
}: {
  /** The person's call on this idea: V1 builds it now, V2 keeps it for later, Drop sends it to Archive. Waiting until they set it. */
  verdict?: 'Waiting' | 'V1' | 'V2' | 'Drop';
}) {
  const waiting = verdict === 'Waiting';
  const word = waiting ? 'Your call' : { V1: 'Build now', V2: 'Later', Drop: 'Drop' }[verdict] || verdict;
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
        {waiting ? null : <VerdictMark verdict={verdict} />}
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
