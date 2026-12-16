# vite.config.ts

`vite.config.ts`, at the project root. Merge it into the project's own; keep its strict lint options and its ignore patterns. It ships as a code block so that a project's own lint and type check never read it as source.

```ts
import inertia from '@inertiajs/vite';
import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import babel from '@rolldown/plugin-babel';
import tailwindcss from '@tailwindcss/vite';
import react, { reactCompilerPreset } from '@vitejs/plugin-react';
import laravel from 'laravel-vite-plugin';
import { defineConfig, lazyPlugins } from 'vite-plus';

export default defineConfig({
    // Lazy, so `vp check` and `vp staged` read the config without starting Laravel's or Wayfinder's plugin.
    plugins: lazyPlugins(() => [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.tsx'],
            refresh: true,
        }),
        inertia(),
        react(),
        babel({ presets: [reactCompilerPreset()] }),
        tailwindcss(),
        wayfinder({ actions: false }),
    ]),
    resolve: {
        tsconfigPaths: true,
    },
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
        // agntc installs skills here, their references included: not the project's source.
        ignorePatterns: ['.agntc/**', '.claude/**'],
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
            typeAware: true,
            typeCheck: true,
            denyWarnings: true,
        },
    },
    fmt: {
        printWidth: 100,
        tabWidth: 4,
        singleQuote: true,
        sortTailwindcss: {
            stylesheet: 'resources/css/app.css',
        },
        ignorePatterns: ['**/*.md', '.agntc/**', '.claude/**'],
    },
});
```
