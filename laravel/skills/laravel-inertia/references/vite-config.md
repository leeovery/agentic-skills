# vite.config.ts

The Laravel changes to react-tooling's `vite.config.ts`. Start from the starter kit's config, merge react-tooling's settings into it, then make these changes. Every setting not shown here is react-tooling's, or the kit's where react-tooling has none.

```ts
export default defineConfig({
    plugins: lazyPlugins(() => [
        // ...the kit's laravel() and inertia()
        // ...react-tooling's react(), babel() and tailwindcss()
        wayfinder({ actions: false }),
    ]),
    staged: {
        '!(*.blade).php': 'composer pint',
        // ...react-tooling's vp fmt line
    },
    lint: {
        ignorePatterns: [
            // ...the kit's patterns, without 'resources/js/components/ui/*'
            // ...react-tooling's patterns
        ],
        overrides: [
            {
                files: ['resources/js/**/*.test.{ts,tsx}'],
                // ...react-tooling's testing-library rules
            },
            {
                files: ['resources/js/components/ui/**'],
                // ...react-components' rules shadcn's components trip
            },
        ],
    },
    fmt: {
        sortTailwindcss: {
            stylesheet: 'resources/css/app.css',
        },
        ignorePatterns: [
            // ...the kit's patterns, 'resources/js/components/ui/*' among them
            // ...react-tooling's patterns
        ],
    },
});
```

The kit leaves `resources/js/components/ui/*` out of the lint; react-components lints the folder under its override instead, so that one pattern goes from the kit's `lint.ignorePatterns`. The `staged` block is [laravel-quality](../../laravel-quality/SKILL.md)'s.
