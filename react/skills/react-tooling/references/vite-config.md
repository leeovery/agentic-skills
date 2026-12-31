# vite.config.ts

The house's `vite.config.ts` for a React app with its source in `src/`. Merge each block into the project's own; the project's other settings stay as they are.

```ts
import babel from '@rolldown/plugin-babel';
import tailwindcss from '@tailwindcss/vite';
import react, { reactCompilerPreset } from '@vitejs/plugin-react';
import { defineConfig } from 'vite-plus';
import { playwright } from 'vite-plus/test/browser-playwright';

export default defineConfig({
    plugins: [react(), babel({ presets: [reactCompilerPreset()] }), tailwindcss()],
    resolve: {
        tsconfigPaths: true,
    },
    // Bundled ahead, these can give the browser tests a second React.
    optimizeDeps: {
        exclude: ['@ui-sdk/react', '@ui-sdk/core', 'cn', 'lucide-react'],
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
            'import/no-cycle': ['error', { ignoreTypes: false }],
            'import/no-duplicates': 'error',
            'import/no-unassigned-import': [
                'error',
                { allow: ['**/*.css', '@testing-library/jest-dom/vitest'] },
            ],
            'react/jsx-no-target-blank': 'error',
            'react/no-array-index-key': 'error',
            'react/only-export-components': 'error',
            'react/react-in-jsx-scope': 'off',
            'react/rules-of-hooks': 'error',
            'react/unsupported-syntax': 'error',
            'typescript/consistent-return': 'off',
            'typescript/consistent-type-definitions': ['error', 'type'],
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
                // Adding to a library's own type takes an interface.
                files: ['**/*.d.ts'],
                rules: {
                    'typescript/consistent-type-definitions': 'off',
                },
            },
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
    test: {
        projects: [
            {
                test: {
                    name: 'node',
                    include: ['src/**/*.test.{ts,tsx}'],
                    exclude: ['src/**/*.browser.test.*'],
                },
            },
            {
                test: {
                    name: 'browser',
                    include: ['src/**/*.browser.test.{ts,tsx}'],
                    testTimeout: 10_000,
                    browser: {
                        enabled: true,
                        headless: true,
                        provider: playwright(),
                        // The browsers the project promises.
                        instances: [{ browser: 'chromium' }, { browser: 'webkit' }],
                    },
                },
            },
        ],
    },
});
```

`import/no-cycle` lets a cycle of types by unless `ignoreTypes` is false.

`typescript/consistent-return` is off because it refuses a `switch` that covers every case. The type check does its job: `noImplicitReturns` finds a path with no return, and a missed case fails the check and the lint.

The React Compiler's plugin needs `@rolldown/plugin-babel`, `@babel/core` and `babel-plugin-react-compiler`; [known-issues.md](known-issues.md) says when plugin-react's own `compiler` option replaces them.

The browser project needs `@vitest/browser-playwright` and `playwright`, and `vitest-browser-react` to mount a component. Each project takes the root config's plugins, Tailwind among them. The stylesheet isn't loaded by itself, so a test that mounts the app's components imports `@/index.css`. A folder with no framework brings its own styles. Query through the `screen` that `await render(...)` returns, as testing-library's rules flag `page.getBy...`.
