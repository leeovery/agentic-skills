# call.md

Copy the block below exactly; fill its `{{PLACEHOLDERS}}` as `README.md` says.

```tsx
function CallMark({ call }: { call: string }) {
  const d = {
    Yes: 'M20 6 9 17l-5-5',
    No: 'M18 6 6 18M6 6l12 12',
    'Send back': 'M9 14 4 9l5-5M4 9h10.5a5.5 5.5 0 0 1 0 11H11',
  }[call] || 'M20 6 9 17l-5-5';
  return (
    <svg layer-name="Mark" width="36" height="36" viewBox="0 0 24 24" fill="none" style={{ flexShrink: 0 }}>
      <path d={d} stroke="var(--color-paper-tile)" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" />
    </svg>
  );
}

/** File furniture, never used in a design. The person's call on a proposal card in a page's Proposed band: they select the square at the card's top right and set Call in the right panel. One per proposal card, beside its Proposal instance in the card's artboard, never in the instance's slot, which can't be clicked into: absolute, 64px from the artboard's top and right, named "Your call". The card is the square's artboard. */
export default function Call({
  call = 'Waiting',
}: {
  /** The person's call on this proposal. Waiting until they set it. */
  call?: 'Waiting' | 'Yes' | 'No' | 'Send back';
}) {
  const waiting = call === 'Waiting';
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
        {waiting ? null : <CallMark call={call} />}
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
          {waiting ? 'Your call' : call}
        </span>
      </div>
    </div>
  );
}
```
