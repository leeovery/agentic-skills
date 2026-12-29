# vite.config.ts

The Laravel changes to react-tooling's `vite.config.ts`. Start from the starter kit's config, merge react-tooling's settings into it, then make these changes. Every setting not shown here is react-tooling's, or the kit's where react-tooling has none.

The kit pins an older Vite+. Move `vite-plus`, `vite` and the `vite` override in its `package.json` to the current release first, all three together, or the browser tests' packages won't install.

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
            // ...the kit's patterns, without 'resources/js/components/ui/*'
            // ...react-tooling's patterns
        ],
    },
});
```

The kit leaves `resources/js/components/ui/*` out of the lint and the format. In react-components the folder is the app's own code, linted under an override and formatted like the rest, so that one pattern goes from both of the kit's `ignorePatterns`. The `staged` block is [laravel-quality](../../laravel-quality/SKILL.md)'s.

The kit's `app.tsx` reads `import.meta.env.VITE_APP_NAME`, an `any` the strict lint refuses. Declare it a `string` in an `ImportMetaEnv` interface in `resources/js/types/vite-env.d.ts`. Its `switch (true)`, which picks each page's layout, fails the lint's check for a missed case: write it as `if`s that return.
