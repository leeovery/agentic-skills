# tsconfig.json

`tsconfig.json`, at the project root. It ships as a code block so that a project's own lint and type check never read it as source.

```json
{
    "compilerOptions": {
        "target": "ES2024",
        "lib": ["ES2024", "DOM", "DOM.Iterable"],
        "module": "preserve",
        "moduleResolution": "bundler",
        "moduleDetection": "force",
        "jsx": "react-jsx",
        "types": ["vite-plus/client"],
        "paths": {
            "@/*": ["./resources/js/*"]
        },
        "noEmit": true,
        "skipLibCheck": true,
        "isolatedModules": true,
        "verbatimModuleSyntax": true,
        "erasableSyntaxOnly": true,
        "forceConsistentCasingInFileNames": true,
        "strict": true,
        "noUncheckedIndexedAccess": true,
        "exactOptionalPropertyTypes": true,
        "noImplicitOverride": true,
        "noFallthroughCasesInSwitch": true
    },
    "include": ["resources/js/**/*.ts", "resources/js/**/*.tsx", "vite.config.ts", "vitest.config.ts"]
}
```
