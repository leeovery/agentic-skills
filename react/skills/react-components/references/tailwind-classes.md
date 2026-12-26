# Tailwind classes

What holds an app's classes to its design: the stylesheet, `cn`, and a test for each.

## The stylesheet

`src/index.css` starts with:

```css
@layer ui-sdk;

@import 'tailwindcss' source('.');
@source not './**/*.test.*';

@theme {
    --color-*: initial;
    --text-*: initial;
    --radius-*: initial;
    --shadow-*: initial;
    --inset-shadow-*: initial;
    --drop-shadow-*: initial;
    --text-shadow-*: initial;
}
```

- **`source()` names the app's folder,** by a path relative to the stylesheet: `source('..')` from `resources/css/app.css`. In one app that took the CSS from 82,580 bytes to 68,028, unminified, and dropped 117 classes nothing in the app names.
- **The app's own values come after the clearing,** as clearing a scale drops what's already in it. A project that keeps shadcn's names defines those again there, such as `--radius-lg`, with its own values.

## `cn`

`cn` takes a text size it doesn't know for a colour, so `cn('text-body', 'text-primary')` drops the size, and it keeps both of two heights or two corners it doesn't know. `src/lib/cn.ts` tells it the names:

```ts
import { createCn } from 'cn/config';

export const cn = createCn<'control'>({
    extend: {
        theme: {
            text: ['body'],
            radius: ['control'],
            spacing: [{ control: ['sm', 'md'] }],
        },
        classGroups: {
            control: [{ control: ['sm', 'md'] }],
        },
        conflictingClassGroups: {
            control: ['h', 'rounded', 'px', 'font-size'],
        },
    },
});
```

The `control` group is for a utility that sets several things, such as a control's size, which takes the place of each class it covers:

```css
@utility control-md {
    @apply h-control-md rounded-control px-3 text-body;
}
```

The lint refuses the plain `cn`, which shadcn's components import as they arrive:

```ts
'no-restricted-imports': [
    'error',
    { paths: [{ name: 'cn', message: 'Import cn from @/lib/cn, which knows the tokens.' }] },
],
```

An override that sets `no-restricted-imports` replaces this one, so it repeats the refusal.

`src/lib/cn.test.ts` reads the tokens out of the stylesheet, so a new one can't be forgotten:

```ts
import { readFile } from 'node:fs/promises';
import path from 'node:path';

import { expect, test } from 'vite-plus/test';

import { cn } from './cn';

const stylesheet = await readFile(path.join(import.meta.dirname, '../index.css'), 'utf8');

// For each kind of token, the class it's used in and another that sets the same thing.
const uses = [
    { kind: 'text', as: 'text', rival: 'text-[1px]' },
    { kind: 'radius', as: 'rounded', rival: 'rounded-full' },
    { kind: 'shadow', as: 'shadow', rival: 'shadow-none' },
    { kind: 'spacing', as: 'h', rival: 'h-1' },
];

const tokens = uses.flatMap(({ kind, as, rival }) =>
    [...stylesheet.matchAll(new RegExp(`^ +--${kind}-([a-z0-9]+(?:-[a-z0-9]+)*):`, 'gm'))].map(
        ([, name]) => ({ token: `${as}-${name}`, rival }),
    ),
);

test.each(tokens)('cn knows what $token sets', ({ token, rival }) => {
    expect(cn(token, rival)).toBe(rival);
    expect(cn(rival, token)).toBe(token);
    expect(cn(token, 'text-primary')).toBe(`${token} text-primary`);
});
```

## The test for dead classes

`src/components/classes.test.ts` reads every class in what a `className`, `cn` or `cva` is given, and in any constant of the same file they use, then compiles each one. It needs `@tailwindcss/node` and `@babel/core`.

```ts
import { glob, readFile } from 'node:fs/promises';
import path from 'node:path';

import { parseSync, traverse, types, type Visitor } from '@babel/core';
import { compile } from '@tailwindcss/node';
import { expect, test } from 'vite-plus/test';

const root = path.dirname(import.meta.dirname);

function classesIn(source: string): string[] {
    const tree = parseSync(source, {
        filename: 'component.tsx',
        configFile: false,
        parserOpts: { plugins: ['typescript', 'jsx'] },
    });
    if (!tree) throw new Error('nothing to parse');

    const found: string[] = [];
    const followed = new Set<string>();
    const take: Visitor = {
        StringLiteral: ({ node }) => void found.push(node.value),
        TemplateElement: ({ node }) => void found.push(node.value.raw),
        Identifier: ({ node, scope }) => {
            const declared = scope.getBinding(node.name)?.path;
            if (!declared?.isVariableDeclarator() || followed.has(node.name)) return;
            followed.add(node.name);
            declared.traverse(take);
        },
        // state === 'open' holds a condition, not a class.
        BinaryExpression: (at) => {
            if (at.node.operator !== '+') at.skip();
        },
        // Its values are names of variants.
        ObjectProperty: (at) => {
            if (types.isIdentifier(at.node.key, { name: 'defaultVariants' })) at.skip();
        },
    };
    traverse(tree, {
        JSXAttribute: (at) => {
            const { name } = at.node.name;
            if (typeof name === 'string' && /className$/i.test(name)) at.traverse(take);
        },
        CallExpression: (at) => {
            const { callee } = at.node;
            if (types.isIdentifier(callee) && ['cn', 'cva'].includes(callee.name)) {
                at.traverse(take);
            }
        },
    });

    return [...new Set(found.flatMap((classes) => classes.split(/\s+/).filter(Boolean)))];
}

// A variant ends at a colon outside brackets: text-[length:13px] has one inside.
function utilityOf(name: string): string {
    let depth = 0;
    let start = 0;
    for (const { 0: mark, index } of name.matchAll(/[[\]():]/g)) {
        if ('[('.includes(mark)) depth++;
        else if ('])'.includes(mark)) depth--;
        else if (depth === 0) start = index + 1;
    }
    return name.slice(start);
}

async function wrongIn(classes: string[]): Promise<string[]> {
    const stylesheet = await readFile(path.join(root, 'index.css'), 'utf8');
    const css = await compile(stylesheet, { base: root, onDependency: () => {} });
    let made = css.build([]);

    return classes.filter((name) => {
        const before = made;
        made = css.build([name]);
        // These mark an element for its children to look at, and make no CSS themselves.
        if (/^(group|peer)(\/|$)/.test(name)) return false;
        return made === before || utilityOf(name).includes('[');
    });
}

const components = await Array.fromAsync(glob('**/*.tsx', { cwd: root }));

test.each(components)('every class in %s makes CSS from a token', async (file) => {
    const source = await readFile(path.join(root, file), 'utf8');

    expect(await wrongIn(classesIn(source))).toEqual([]);
});

test('a wrong class is found wherever it is', async () => {
    const classes = classesIn(`
        const look = 'bg-constant';
        const variants = cva('bg-variant', { defaultVariants: { size: 'sm' } });
        const box = (
            <a className={cn(look, state === 'open' && 'bg-condition', 'hover:text-[length:13px]')}>
                <b className="group/box p-1 [&_svg]:p-1 bg-plain" title="Not one" />
            </a>
        );
    `);

    expect((await wrongIn(classes)).toSorted()).toEqual([
        'bg-condition',
        'bg-constant',
        'bg-plain',
        'bg-variant',
        'hover:text-[length:13px]',
    ]);
});
```

A project that allows bracketed values drops the `utilityOf` check. One with a single look refuses `dark:` here too.
