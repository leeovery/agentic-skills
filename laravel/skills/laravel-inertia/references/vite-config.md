# vite.config.ts

The house's changes to the starter kit's `vite.config.ts`. Merge each block into the kit's own; the kit's other settings stay as they are.

```ts
import babel from '@rolldown/plugin-babel';
import react, { reactCompilerPreset } from '@vitejs/plugin-react';

export default defineConfig({
    plugins: lazyPlugins(() => [
        // ...the kit's laravel() and inertia()
        react(),
        babel({ presets: [reactCompilerPreset()] }),
        tailwindcss(),
        wayfinder({ actions: false }),
    ]),
    lint: {
        plugins: ['typescript', 'unicorn', 'oxc', 'import', 'react', 'jsx-a11y', 'vitest'],
        categories: {
            correctness: 'error',
            suspicious: 'error',
        },
        rules: {
            'import/no-cycle': 'error',
            'import/no-duplicates': 'error',
            'import/no-unassigned-import': [
                'error',
                { allow: ['@testing-library/jest-dom/vitest'] },
            ],
            'react/jsx-no-target-blank': 'error',
            'react/no-array-index-key': 'error',
            'react/only-export-components': 'error',
            'react/react-in-jsx-scope': 'off',
            'react/rules-of-hooks': 'error',
            'react/unsupported-syntax': 'error',
            'typescript/no-deprecated': 'error',
            'typescript/no-explicit-any': 'error',
            'typescript/no-misused-promises': 'error',
            'typescript/no-non-null-assertion': 'error',
            'typescript/no-unsafe-argument': 'error',
            'typescript/no-unsafe-assignment': 'error',
            'typescript/no-unsafe-call': 'error',
            'typescript/no-unsafe-function-type': 'error',
            'typescript/no-unsafe-member-access': 'error',
            'typescript/no-unsafe-return': 'error',
            'typescript/switch-exhaustiveness-check': 'error',
            'vite-plus/prefer-vite-plus-imports': 'error',
            'vitest/no-conditional-in-test': 'error',
            'vitest/no-identical-title': 'error',
        },
        ignorePatterns: [
            // ...the kit's patterns, without 'resources/js/components/ui/*'
            '.agntc/**',
            '.claude/**',
        ],
        jsPlugins: [
            { name: 'vite-plus', specifier: 'vite-plus/oxlint-plugin' },
            { name: 'testing-library', specifier: 'eslint-plugin-testing-library' },
        ],
        overrides: [
            {
                files: ['resources/js/**/*.test.{ts,tsx}'],
                rules: {
                    'testing-library/await-async-queries': 'error',
                    'testing-library/await-async-utils': 'error',
                    'testing-library/no-await-sync-queries': 'error',
                    'testing-library/no-container': 'error',
                    'testing-library/no-debugging-utils': 'error',
                    'testing-library/no-node-access': 'error',
                    'testing-library/no-unnecessary-act': 'error',
                    'testing-library/no-wait-for-multiple-assertions': 'error',
                    'testing-library/no-wait-for-side-effects': 'error',
                    'testing-library/prefer-find-by': 'error',
                    'testing-library/prefer-presence-queries': 'error',
                    'testing-library/prefer-screen-queries': 'error',
                    'testing-library/prefer-user-event': 'error',
                },
            },
            {
                // shadcn's components stay as its registry writes them, so the rules its idiom trips are off here.
                files: ['resources/js/components/ui/**'],
                rules: {
                    'jsx-a11y/label-has-associated-control': 'off',
                    'jsx-a11y/prefer-tag-over-role': 'off',
                    'react/no-array-index-key': 'off',
                    'react/only-export-components': 'off',
                },
            },
        ],
        options: {
            // ...the kit's typeAware and denyWarnings
            typeCheck: true,
        },
    },
    fmt: {
        printWidth: 100,
        ignorePatterns: [
            // ...the kit's patterns, 'resources/js/components/ui/*' among them
            '**/*.md',
            '.agntc/**',
            '.claude/**',
        ],
    },
});
```

The shadcn override's four rules are the ones its components trip today; [known-issues.md](known-issues.md) says how to tell when one can go back on.
