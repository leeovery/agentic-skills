# A walled folder

A folder kept free of React, or of the app, holds only if nothing gets round its lint. The examples wall off `src/pricing/`, a shop's price rules, which import only each other.

## The lint

The overrides, merged into the lint config of `vite.config.ts`:

```ts
import { defineConfig } from 'vite-plus';
import type { OxlintOverride } from 'vite-plus/lint';

type Refusal = { message: string } & ({ group: string[] } | { regex: string });

const refuse = (files: string[], ...patterns: Refusal[]): OxlintOverride => ({
    files,
    rules: { 'no-restricted-imports': ['error', { patterns }] },
});

const climb: Refusal = {
    regex: '(^|/)[.][.](/|$)',
    message: 'Write the whole path, as @/pricing/total.',
};

const testHelper: Refusal = {
    regex: '(^|/)testing(/|[.][a-z]+$|$)',
    message: 'Only a test imports the test helpers.',
};

// A test, or a helper kept in testing.ts or in a testing folder.
const ofTests = (folder: string) => [`${folder}/**/{*.test,testing}.*`, `${folder}/**/testing/**`];

// Climbs are let in here, as a refusal of their own stops them and says what to write.
const allOthers = (...allowed: string[]): Refusal => ({
    group: ['*', '!./**', '!..', '!../**', ...allowed.map((from) => `!${from}`)],
    message: 'Pricing imports nothing from outside its folder.',
});

export default defineConfig({
    lint: {
        overrides: [
            refuse(['src/**'], testHelper),
            refuse(ofTests('src')),
            {
                files: ['src/pricing/**'],
                rules: {
                    'no-restricted-properties': [
                        'error',
                        { property: 'glob', message: 'Import each file by its name.' },
                    ],
                    'react/jsx-filename-extension': ['error', { extensions: ['.never'] }],
                    'typescript/consistent-type-imports': 'error',
                    'typescript/triple-slash-reference': [
                        'error',
                        { lib: 'never', path: 'never', types: 'never' },
                    ],
                },
            },
            refuse(['src/pricing/**'], climb, testHelper, allOthers('@/pricing/**')),
            refuse(ofTests('src/pricing'), climb, allOthers('@/pricing/**', 'vite-plus/test')),
        ],
    },
});
```

The order matters twice. The last override that fits a file replaces the rule's whole list, the project's own included, so each one repeats what it still refuses, and the tests' come after the folder's. In a list, every `regex` comes before the group with `!` in it; [known-issues.md](known-issues.md) says why.

What each part closes:

- **`./../x`, `@/pricing/../x` and `./a/../../x`:** a pattern for `../` looks only at the start of the path, so `climb` looks for a `..` anywhere in it.
- **`.mts` and the other extensions:** `files` matches the folder, `src/pricing/**`, where `*.{ts,tsx}` would let them by.
- **JSX with no import:** the automatic runtime writes the import after the lint has run, so `react/jsx-filename-extension` allows JSX in no file there.
- **`import('react').ReactNode` as a type:** `typescript/consistent-type-imports`.
- **`import.meta.glob('../**')` and `/// <reference types="react" />`:** neither is an import to the lint, so `no-restricted-properties` and `typescript/triple-slash-reference` refuse them.
- **Test helpers imported by code that ships:** they sit beside it, in `testing.ts` or a `testing` folder, and nothing else would notice them in the bundle, so `testHelper` refuses them by name everywhere but in tests and other helpers.

## Which `..` rule

**Imports by alias: refuse every `..`,** as above. This suits a project that writes `@/pricing/total`. A climb that stays inside the folder is an honest mistake, so the message says what to write.

**Imports by relative path: refuse only the climbs that leave.** This suits a project whose folder imports its own files as `../total`. A leading climb is counted against how deep the file sits, with one override for each depth, and a `..` after any other segment is refused. A folder inside `testing/` keeps the shipped code's walls, so helpers sit straight in it. These replace `climb` and the last two overrides:

```ts
const leaves = 'Pricing imports nothing from outside its folder.';

// As in ./../x, ./a/../../x or @/pricing/../x.
const lateClimb: Refusal = {
    regex: '(^|/)([.]|[^/]*[^./][^/]*)/(.*/)?[.][.](/|$)',
    message: leaves,
};

const climbsOut = (depth: number): Refusal => ({
    regex: `^([.][.](/+|$)){${depth + 1}}`,
    message: leaves,
});

const tooDeep: Refusal = {
    regex: '(^|/)[.][.](/|$)',
    message: 'Add this depth to the walls in vite.config.ts.',
};

const depths = [0, 1, 2].map((depth) => ({ depth, folder: `src/pricing/${'*/'.repeat(depth)}` }));

const overrides = [
    // Holds any file deeper than the depths below, which would otherwise have no wall.
    refuse(['src/pricing/**'], tooDeep, testHelper, allOthers()),
    ...depths.flatMap(({ depth, folder }) => {
        const climbs = [lateClimb, climbsOut(depth)];

        return [
            refuse([`${folder}*`], ...climbs, testHelper, allOthers()),
            refuse([`${folder}{*.test,testing}.*`], ...climbs, allOthers('vite-plus/test')),
        ];
    }),
    // After every depth's own, as a file in testing/ sits one deeper than the folder that holds it.
    ...depths.map(({ depth, folder }) =>
        refuse(
            [`${folder}testing/*`],
            lateClimb,
            climbsOut(depth + 1),
            allOthers('vite-plus/test'),
        ),
    ),
];
```

## The type check

`React.ReactNode` needs no import, as React's types declare a global, so the lint can't see it. A `tsconfig.json` in the folder, `src/pricing/tsconfig.json`, checks it with no types from outside:

```json
{
    "extends": "../../tsconfig.json",
    "compilerOptions": { "types": [] },
    "include": ["."],
    "exclude": ["**/*.test.*", "**/testing.*", "**/testing/**"]
}
```

`React.ReactNode` then fails with "Cannot find namespace 'React'", and `import.meta.glob` fails too. `vp check` uses the file for the folder's own code with nothing more to set, and still checks the tests and their helpers with the project's. Keep it in the folder and call it `tsconfig.json`: one beside the project's, such as `tsconfig.pricing.json`, is passed over in silence unless the project's `references` name it, ahead of any other that includes the folder.

## The test

`src/walls.test.ts` lints sample files in a temporary project with the real config, each trying one way round. It needs Node's types. Copy in every file `vite.config.ts` imports, and add a sample for each new wall. The relative form refuses both `whole-path.ts` samples as well; add samples to it from a folder down, and from one deeper than the depths listed.

```ts
import { execFile } from 'node:child_process';
import { cp, mkdir, mkdtemp, rm, symlink, writeFile } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import path from 'node:path';

import { afterAll, beforeAll, expect, test } from 'vite-plus/test';

const imports = (from: string) => `import { a } from '${from}';\nexport const b = a;\n`;

const allowed = {
    'near.ts': imports('./total'),
    'whole-path.ts': imports('@/pricing/total'),
    'helped.test.ts': imports('./testing'),
    'helped-from-a-folder.test.ts': imports('./testing/preview'),
    'testing/preview.ts': imports('./server'),
    'testing/uses-vitest.ts': imports('vite-plus/test'),
    'testing/whole-path.ts': imports('@/pricing/testing/server'),
};

const refused = {
    'climbs.ts': imports('../lib/money'),
    'climbs-late.ts': imports('./../lib/money'),
    'climbs-by-alias.ts': imports('@/pricing/../lib/money'),
    'package.ts': imports('cn'),
    'other-extension.mts': imports('react'),
    'jsx.tsx': 'export const Total = () => <b />;\n',
    'type-in-place.ts': "export type A = import('react').ReactNode;\n",
    'glob.ts': "export const a = import.meta.glob('../**');\n",
    'reference.ts': '/// <reference types="react" />\nexport const a = 1;\n',
    'ships-a-helper.ts': imports('./testing'),
    'ships-from-a-folder.ts': imports('./testing/preview'),
    'ships-from-a-folder-by-alias.ts': imports('@/pricing/testing/preview'),
};

const walls = [
    'eslint(no-restricted-imports)',
    'eslint(no-restricted-properties)',
    'react(jsx-filename-extension)',
    'typescript(consistent-type-imports)',
    'typescript(triple-slash-reference)',
];

type Diagnostic = { code: string; filename: string };

const root = path.dirname(import.meta.dirname);
let project: string;
let found: Diagnostic[];

async function lint(cwd: string) {
    const { promise: report, resolve } = Promise.withResolvers<string>();
    // The lint exits with an error when it finds anything, so only its report is read.
    execFile(
        path.join(cwd, 'node_modules/.bin/vp'),
        ['lint', '--format', 'json', 'src'],
        { cwd },
        (_, out) => resolve(out),
    );
    // oxlint-disable-next-line typescript/no-unsafe-type-assertion -- the lint's own report
    return (JSON.parse(await report) as { diagnostics: Diagnostic[] }).diagnostics;
}

beforeAll(async () => {
    project = await mkdtemp(path.join(tmpdir(), 'walls-'));
    await mkdir(path.join(project, 'src/pricing/testing'), { recursive: true });
    await symlink(path.join(root, 'node_modules'), path.join(project, 'node_modules'));
    await Promise.all([
        ...['package.json', 'tsconfig.json', 'vite.config.ts'].map((name) =>
            cp(path.join(root, name), path.join(project, name)),
        ),
        ...Object.entries({ ...allowed, ...refused }).map(([name, source]) =>
            writeFile(path.join(project, 'src/pricing', name), source),
        ),
    ]);
    found = await lint(project);
}, 60_000);

afterAll(() => rm(project, { recursive: true }));

const stopping = (name: string) =>
    found.filter(
        ({ code, filename }) => filename === `src/pricing/${name}` && walls.includes(code),
    );

test.each(Object.keys(allowed))('%s is let through', (name) => {
    expect(stopping(name)).toEqual([]);
});

test.each(Object.keys(refused))('%s is stopped', (name) => {
    expect(stopping(name)).not.toEqual([]);
});
```
