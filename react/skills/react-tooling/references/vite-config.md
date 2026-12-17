# vite.config.ts

The house's `vite.config.ts` for a React app with its source in `src/`. Merge each block into the project's own; the project's other settings stay as they are.

```ts
import babel from '@rolldown/plugin-babel';
import tailwindcss from '@tailwindcss/vite';
import react, { reactCompilerPreset } from '@vitejs/plugin-react';
import { defineConfig } from 'vite-plus';

export default defineConfig({
    plugins: [react(), babel({ presets: [reactCompilerPreset()] }), tailwindcss()],
    resolve: {
        tsconfigPaths: true,
    },
    staged: {
        // A project that formats another language on commit, such as a Laravel app with Pint, keeps that line beside this one.
        '*.{css,js,json,jsx,ts,tsx}': 'vp fmt --no-error-on-unmatched-pattern',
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
        ignorePatterns: ['.agntc/**', '.claude/**'],
        jsPlugins: [
            { name: 'vite-plus', specifier: 'vite-plus/oxlint-plugin' },
            { name: 'testing-library', specifier: 'eslint-plugin-testing-library' },
        ],
        overrides: [
            {
                files: ['src/**/*.test.{ts,tsx}'],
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
            stylesheet: 'src/index.css',
        },
        ignorePatterns: ['**/*.md', '.agntc/**', '.claude/**'],
    },
});
```

The React Compiler's plugin needs `@rolldown/plugin-babel` and `babel-plugin-react-compiler`; [known-issues.md](known-issues.md) says when plugin-react's own `compiler` option replaces them.
