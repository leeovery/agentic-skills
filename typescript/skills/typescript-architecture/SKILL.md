---
name: typescript-architecture
description: How the house organises TypeScript outside its components, in an app or a script Node runs - a folder for each subject with imports going one way, a function unless something holds state, the part everything goes through kept to wiring, late answers dropped, whatever starts something handing back what stops it, one way to write types, names and functions, and scripts and tests held to the same bar. Use when starting an app or a feature, adding a module, a class or a folder, when a file or a class keeps growing, when two files import each other, when holding state or sending a request outside a component, when writing a type, a constant or a script.
---

# TypeScript Architecture

The house's TypeScript is many small modules, each about one subject, with imports that go one way. It goes wrong in one way more than any other: a class or a module in the middle that everything passes through. It starts as wiring, the next feature always fits in it, and each change to it looks sound alone. Most of what's here keeps that middle thin.

The engineering principles hold what's true of any language. A framework's own skill says where its files go and how they're exported, and wins where it differs.

## Rules

### Where code lives

- **Plan the subjects before the code.** List what the app is about, and say which subject may import which. One that turns up later gets its folder before its first file, because a subject left in the nearest folder is soon part of it.
- **A folder is a subject, not a kind of file.** `orders/` holds its state, its working out, its components and their tests. A shared folder, such as `lib`, holds only what several subjects use; a file there that one subject uses is that subject's.
- **Imports go one way, and the lint holds it.** A subject imports what's shared, and another subject only where the plan says so. A folder gets its wall, a lint allowlist of what it may import, in the commit that makes it, because the first import the wrong way goes unseen. The react plugin's `react-tooling` skill has a wall and its test.
- **No cycles, of types either:** `'import/no-cycle': ['error', { ignoreTypes: false }]`, as Oxlint lets a cycle of types by without that. A cycle says that something both files need has no home yet, most often a type left in the parent that first needed it.
- **No barrel files.** Import from the file that has the thing. An `index.ts` hides which part of a folder is used, and joins files into cycles nobody wrote.
- **Only the entry file makes what lives as long as the app.** It makes each once and hands it on. A module that makes its own as it loads gives every test the same one, and nothing says who else has it.

### Shape

- **A function, unless something holds state.** A class holds one model's state, and what's worked out from values is a function in a module of its own, tested with values.
- **The part everything goes through is wiring, and holds no rules.** It builds its parts and passes each call to the one it's for. "It all goes through here" is a reason for one door, never for one class behind it.
- **Fields that change together are one value, replaced whole:** a union of named states, never flags and results set one after another, so nobody reads half of a change.
- **A part declares what it needs,** as a small type beside it, and never takes a whole class to use three of its methods. Types match by shape, so the class needn't know, and a test hands over an object with those three.

### Types and names

Where either of two forms will do, these say which, so projects read alike. Where one does the job better, that one wins. A type or a function already written the other way stays as it is.

- **`type` where either will do, `interface` where it does the job better.** An `interface` is for a shape that extends another, because the checker refuses a field that doesn't fit, where `&` lets it by as a type nothing can satisfy. It's also the only way to add to a type that a library or the browser declares. A `type` says unions and types worked out from others, and passes as a plain record or JSON, where an `interface` is refused.
- **A function named at the top of a module leans to `function`, and any other to an arrow.** Most TypeScript is written that way, and a file can then open with its main thing, the helpers below. An arrow does better inside another function, where it keeps the `this` around it and any check already made on a value, and where it takes its whole type from elsewhere: `const load: Loader = …`.
- **A fixed value is in capitals, with its unit:** `RETRY_AFTER_MS`, for a number, a string or a table of them written at the top of a module. It then reads as fixed wherever it's used. What's made as the program runs, such as a store or a schema, is named like any other value.
- **`private` for what a class keeps to itself,** and `#` where it has to be hidden while the program runs too.
- **No enums.** A union of strings reads the same in the code, on the wire and in a failing test.
- **Named exports, from a file in kebab case** named for what it exports.
- **Types for what the server sends are generated from the server's own,** by a script a gate runs, so a change there fails the type check here.

### What starts, and what ends

- **State outside a component is held in one small store type, the project's own:** `get`, `set`, and a `subscribe` that returns what stops it. No library for it, and no list of listeners written by hand in each module, which is the same code many times over with its own faults each time.
- **Whatever starts something hands back what ends it,** in one form across the project, because a listener left behind shows up as a fault somewhere else.
- **An answer is taken only if it's still the one wanted.** Every `await` is a gap in which somebody typed again, closed it or left. Whoever asked keeps which request was the last, and an older answer changes nothing.

### Scripts

- **A script is the project's code:** TypeScript that Node runs as it is, covered by the lint, the types and the format. A `.mjs` beside the code is the one file nobody checks, and it grows like any other.
- **Its entry file reads as what it does:** named calls, in order, with the parts in files of their own.

### Tests

- **Cut along the seams of what they test:** a file for each part, and one for the wiring that covers only how the parts meet.
- **A helper has one owner:** `testing.ts` in its subject's folder, or a shared `testing/` that product code can't import.
- **No test sleeps.** It turns a fake clock, or waits by name for what should happen. A sleep is too short on a busy machine and too long on every other.

## Example

Finding orders as somebody types. The store is the project's one way to hold state outside a component:

```ts
// state/store.ts
export type Store<T> = {
    get: () => T;
    subscribe: (hear: () => void) => () => void;
};

export function createStore<T>(first: T): Store<T> & { set: (next: T) => void } {
    let current = first;
    const listeners = new Set<() => void>();

    return {
        get: () => current,
        set(next) {
            current = next;
            for (const hear of listeners) {
                hear();
            }
        },
        subscribe(hear) {
            listeners.add(hear);

            return () => {
                listeners.delete(hear);
            };
        },
    };
}
```

The search holds one model: how the finding stands, as named states. It declares the one method it needs, and drops an answer nobody wants any more:

```ts
// orders/order-search.ts
import type { Store } from '../state/store.ts';
import { createStore } from '../state/store.ts';
import type { Order } from './order.ts';

export type Finding =
    | { state: 'resting' }
    | { state: 'looking'; words: string }
    | { state: 'found'; words: string; orders: Order[] }
    | { state: 'failed'; words: string; reason: string };

type FindsOrders = {
    find: (words: string, signal: AbortSignal) => Promise<Order[]>;
};

export class OrderSearch {
    private readonly current = createStore<Finding>({ state: 'resting' });
    private readonly source: FindsOrders;
    private last = new AbortController();

    constructor(source: FindsOrders) {
        this.source = source;
    }

    get finding(): Store<Finding> {
        return this.current;
    }

    async find(words: string): Promise<void> {
        this.last.abort();
        this.last = new AbortController();
        const { signal } = this.last;

        if (words === '') {
            this.current.set({ state: 'resting' });
            return;
        }

        this.current.set({ state: 'looking', words });
        const next = await this.ask(words, signal);

        if (!signal.aborted) {
            this.current.set(next);
        }
    }

    private async ask(words: string, signal: AbortSignal): Promise<Finding> {
        try {
            return { state: 'found', words, orders: await this.source.find(words, signal) };
        } catch (error) {
            return { state: 'failed', words, reason: String(error) };
        }
    }
}
```

Its test hands over an object with the one method, and answers in the order that hurts:

```ts
// orders/order-search.test.ts
test('drops an older answer that comes last', async () => {
    const answers = new Map<string, (orders: Order[]) => void>();
    const search = new OrderSearch({
        find: (words) => new Promise((answer) => answers.set(words, answer)),
    });
    const both = [search.find('Sar'), search.find('Sarah')];

    answers.get('Sarah')?.([{ id: '2', customer: 'Sarah Collins' }]);
    answers.get('Sar')?.([{ id: '1', customer: 'James Carter' }]);
    await Promise.all(both);

    expect(search.finding.get()).toMatchObject({ state: 'found', words: 'Sarah' });
});
```

## When the middle has grown

The signs: methods on many subjects, fields in groups that no method uses together, and a rule that can't be tested without building everything. Then, a step at a time:

1. Pin with a test whatever depends on order: what's cleared when, what a late answer may do.
2. Take out what's only worked out, as functions of values. It's most of it, and the safest.
3. Take out one group of fields at a time, with the methods that touch only those.
4. Cut the test file the same way, in the same change.
5. What's left passes calls on. If it still decides something, that belongs to one of the parts.

## Anti-patterns

- ❌ A feature added to the class in the middle because it already has everything → a part of its own, handed the two things it uses.
- ❌ `utils/helpers.ts`, or one `types.ts` for the app → each thing beside what it serves.
- ❌ `constructor(private app: App)` to reach three of its methods → a type with those three.
- ❌ `isLoading`, `hasFailed` and `results` set one after another → one union, set once.
- ❌ `await sleep(200)` in a test → a fake clock, or a wait for what should happen.
- ❌ `const maxTries = 3` at the top of a module → `MAX_TRIES`.
- ❌ `scripts/check.mjs`, outside the lint and the types → `scripts/check.ts`, in them.
