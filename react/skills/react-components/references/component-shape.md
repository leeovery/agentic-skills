# The shape of a component

Read when writing a screen, or when a component has grown a second job. The example is an orders screen: a search, a list whose rows can be ticked, and a bar that says what the ticked orders come to.

Written as one component, it holds the search text, the ticked orders, the filtering, the sum, the row's markup and the bar's, and every later feature lands in the same function. Each of those is a job, so each is a part.

## The screen lays out its parts

`orders-screen.tsx`:

```tsx
import { useState } from 'react';
import type { Order } from './order';
import { matching, withIds } from './order';
import { OrderList } from './order-list';
import { OrderSearch } from './order-search';
import { TickedBar } from './ticked-bar';
import { useTicked } from './use-ticked';

export function OrdersScreen({ orders }: { orders: Order[] }) {
    const [search, setSearch] = useState('');
    const ticked = useTicked();

    return (
        <>
            <OrderSearch value={search} onChange={setSearch} />
            <OrderList
                orders={matching(orders, search)}
                ticked={ticked.ids}
                onTick={ticked.toggle}
            />
            <TickedBar orders={withIds(orders, ticked.ids)} onClear={ticked.clear} />
        </>
    );
}
```

It says what's on the screen and nothing of how any of it works. The search text is here because two parts need it.

## State that changes together is a hook

`use-ticked.ts`:

```ts
import { useState } from 'react';

export function useTicked() {
    const [ids, setIds] = useState<ReadonlySet<string>>(new Set());

    function toggle(id: string) {
        setIds((current) => {
            const next = new Set(current);

            if (!next.delete(id)) {
                next.add(id);
            }

            return next;
        });
    }

    function clear() {
        setIds(new Set());
    }

    return { ids, toggle, clear };
}
```

## What's worked out is a plain function

`order.ts`:

```ts
export type Order = { id: string; reference: string; pence: number };

export function matching(orders: Order[], search: string): Order[] {
    const wanted = search.trim().toLowerCase();

    return orders.filter((order) => order.reference.toLowerCase().includes(wanted));
}

export function withIds(orders: Order[], ids: ReadonlySet<string>): Order[] {
    return orders.filter((order) => ids.has(order.id));
}

export function totalPence(orders: Order[]): number {
    return orders.reduce((total, order) => total + order.pence, 0);
}
```

Each is tested with values alone, with nothing rendered:

```ts
test('finds an order by part of its reference, whatever the case', () => {
    const orders = [anOrder({ reference: 'AB-100' }), anOrder({ reference: 'CD-200' })];

    expect(matching(orders, ' ab ')).toEqual([orders[0]]);
});
```

## A part does one thing

`ticked-bar.tsx`:

```tsx
import { Button } from '@/components/ui/button';
import { formatPence } from '@/lib/format-pence';
import type { Order } from './order';
import { totalPence } from './order';

export function TickedBar({ orders, onClear }: { orders: Order[]; onClear: () => void }) {
    if (orders.length === 0) {
        return null;
    }

    return (
        <output>
            {orders.length} ticked, {formatPence(totalPence(orders))}
            <Button onClick={onClear}>Clear</Button>
        </output>
    );
}
```

## Flags that stand for one state

A refund that can be asked about, sent and refused tends to arrive as `isAsking`, `isSending`, `hasFailed` and `reason`: sixteen combinations, of which four make sense. Name the four, and the rest can't be written:

```ts
type Refund =
    | { state: 'none' }
    | { state: 'asking'; order: Order }
    | { state: 'sending'; order: Order }
    | { state: 'failed'; order: Order; reason: string };
```

The component then switches on `refund.state`, and the type check finds a state it forgot.

## Where not to cut

A part handed most of its parent's state, or one that makes sense only beside the line it was cut from, is the same job in two files. Put it back, and look for the job again.
