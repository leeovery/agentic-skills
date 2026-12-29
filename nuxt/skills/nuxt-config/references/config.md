# Configuration Patterns

## nuxt.config.ts

Build-time configuration for Nuxt:

```typescript
// nuxt.config.ts
export default defineNuxtConfig({
  // SPA mode - SSR disabled
  ssr: false,

  // Extend shared layers
  extends: [
    '../../../nuxt-layers/base',
    '../../../nuxt-layers/nuxt-ui',
    '../../../nuxt-layers/x-ui',
  ],

  // Compatibility - the day the project starts
  compatibilityDate: '2026-12-29',

  // Modules
  modules: [
    'nuxt-auth-sanctum',
    'reka-ui/nuxt',
    '@nuxt/eslint',
    '@nuxt/ui',
  ],

  // Dev tools - install @nuxt/devtools as a dev dependency
  devtools: { enabled: true },

  // Component auto-import without path prefix
  components: [{ path: 'components', pathPrefix: false }],

  // Sanctum authentication
  sanctum: {
    baseUrl: process.env.NUXT_PUBLIC_API_URL,
    endpoints: {
      login: '/login',
      user: '/user',
      csrf: '/csrf-cookie',
      logout: '/logout',
    },
    csrf: {
      cookie: 'XSRF-TOKEN',
      header: 'X-XSRF-TOKEN',
    },
    redirect: {
      onAuthOnly: '/auth/login',
      onGuestOnly: '/',
      onLogin: '/',
      onLogout: '/auth/login',
    },
  },

  // Icon configuration
  icon: {
    serverBundle: 'remote',
    clientBundle: {
      scan: true,
      includeCustomCollections: true,
    },
    customCollections: [
      {
        prefix: 'custom',
        dir: './app/assets/icons',
      },
    ],
  },

  // Runtime configuration
  runtimeConfig: {
    public: {
      // API URLs
      apiUrl: undefined,

      // Repositories with their own base URL: set each in .env, as an empty one replaces apiUrl
      repositories: {
        posts: { fetchOptions: { baseURL: undefined } },
        authors: { fetchOptions: { baseURL: undefined } },
      },

      // External service URLs
      externalService: { urls: { api: undefined } },
    },
  },

  // UI configuration
  ui: {
    colorMode: false,
    theme: {
      colors: ['primary', 'secondary', 'success', 'info', 'warning', 'error', 'neutral'],
    },
  },

  // Tailwind CSS - @nuxt/ui registers the Vite plugin
  css: ['~/assets/css/main.css'],

  // TypeScript - shared by every generated tsconfig
  typescript: {
    tsConfig: {
      compilerOptions: { strictPropertyInitialization: false },
    },
  },
})
```

---

## app.config.ts

Runtime application configuration:

```typescript
// app/app.config.ts
import PostRepository from '~/repositories/PostRepository'
import AuthorRepository from '~/repositories/AuthorRepository'
import CommentRepository from '~/repositories/CommentRepository'
import appendSource from '~/interceptors/request/append-source'
import errorHandler from '~/interceptors/response/error-handler'
import { TooManyRequestsError } from '#layers/base/app/errors/too-many-requests-error'
import { ValidationError } from '#layers/base/app/errors/validation-error'

export default defineAppConfig({
  // Repository registration
  repositories: {
    // Simple format (uses global apiUrl)
    posts: PostRepository,
    authors: AuthorRepository,
    comments: CommentRepository,

    // Extended format with custom fetch options
    externalService: {
      repository: ExternalRepository,
      fetchOptions: {
        baseURL: 'https://external-api.example.com',
        timeout: 30000,
      },
    },
  },

  // HTTP interceptors
  interceptors: {
    request: [appendSource],
    response: [errorHandler],
  },

  // Error handlers by status code
  errorHandlers: {
    401: async ({ response, flash }) => {
      flash.error('Session expired. Please log in again.')
      return navigateTo('/auth/login')
    },
    403: async ({ flash }) => {
      flash.error('Access denied.')
    },
    404: '/not-found',  // String = redirect path
    422: async ({ response }) => {
      return Promise.reject(new ValidationError(response))
    },
    429: async ({ response }) => {
      return Promise.reject(new TooManyRequestsError(response, response.url, null))
    },
    500: async ({ flash }) => {
      flash.error('Server error. Please try again later.')
    },
  },

  // Permission system
  permissions: {
    globalMiddleware: true,  // Check the `permissions` meta of every page
  },

  // Shadow cache settings
  shadowCache: {
    sweepMaxEntries: 500,
    sweepIdleExpire: 60 * 60 * 1000,  // 1 hour
  },

  // Query settings
  useQuery: {
    defaultTtl: 5 * 60 * 1000,  // 5 minutes
  },
})
```

---

## Environment Variables

### Standard Variables

```bash
# .env
# API Configuration
NUXT_PUBLIC_API_URL=https://api.example.com

# External services
NUXT_PUBLIC_EXTERNAL_SERVICE_URLS_API=https://external.example.com

# WebSocket (Laravel Echo)
NUXT_PUBLIC_ECHO_KEY=your-pusher-key
NUXT_PUBLIC_ECHO_HOST=echo.example.com
NUXT_PUBLIC_ECHO_SCHEME=https
NUXT_PUBLIC_ECHO_PORT=443
```

### Per-Repository Overrides

```bash
# Override specific repository base URLs
NUXT_PUBLIC_REPOSITORIES_POSTS_FETCH_OPTIONS_BASE_URL=https://posts-api.example.com
NUXT_PUBLIC_REPOSITORIES_AUTHORS_FETCH_OPTIONS_BASE_URL=https://authors-api.example.com
```

### Environment Files

```
.env           # Default environment
.env.local     # Local overrides (not committed)
.env.live      # Production environment
```

---

## Runtime Config Access

```typescript
// In components/composables
const config = useRuntimeConfig()

// Public config
const apiUrl = config.public.apiUrl

// Repository config
const postsBaseUrl = config.public.repositories.posts.fetchOptions.baseURL
```

---

## App Config Access

```typescript
// In components/composables
const appConfig = useAppConfig()

// Access repositories config
const repoConfig = appConfig.repositories

// Access error handlers
const handlers = appConfig.errorHandlers
```

---

## tsconfig.json

```json
{
  "files": [],
  "references": [
    { "path": "./.nuxt/tsconfig.app.json" },
    { "path": "./.nuxt/tsconfig.server.json" },
    { "path": "./.nuxt/tsconfig.shared.json" },
    { "path": "./.nuxt/tsconfig.node.json" }
  ]
}
```

Leave this file as it is, and set compiler options in `nuxt.config.ts` under `typescript.tsConfig`, as above.

`nuxt typecheck` runs `vue-tsc`, which doesn't work with TypeScript 7 yet. Install `typescript@6`.

---

## eslint.config.mjs

```javascript
import withNuxt from './.nuxt/eslint.config.mjs'

export default withNuxt({
  rules: {
    'vue/multi-word-component-names': 'off',
    'vue/no-v-html': 'off',
    '@typescript-eslint/no-unused-vars': ['error', { argsIgnorePattern: '^_' }],
    'import/order': 'off',
  },
})
```

---

## Tailwind CSS Configuration

```css
/* app/assets/css/main.css */
@import "tailwindcss";
@import "@nuxt/ui";

@theme static {
  /* Custom fonts */
  --font-sans: 'Inter', sans-serif;
}
```

Set the primary and neutral colours in `app/app.config.ts` under `ui.colors`. See [nuxt-design-tokens](../../nuxt-design-tokens/SKILL.md).

---

## Configuration Hierarchy

```
nuxt.config.ts       → Build-time, modules, layers
    ↓
app/app.config.ts    → Runtime, repositories, handlers
    ↓
.env                 → Environment-specific values
    ↓
runtimeConfig        → Merged and available at runtime
```

---

## Module Augmentation

Extend TypeScript types for config:

```typescript
// In app/app.config.ts
declare module 'nuxt/schema' {
  interface AppConfigInput {
    repositories?: Record<string, RepositoryClass | RepositoryConfig>
    errorHandlers?: Record<number, ErrorHandler>
    permissions?: { globalMiddleware?: boolean }
  }
}

export default defineAppConfig({
  // TypeScript now knows these types
})
```

---

## Related Skills

- **[nuxt-layers](../../nuxt-layers/SKILL.md)** - Layer configuration
- **[nuxt-repositories](../../nuxt-repositories/SKILL.md)** - Repository registration
- **[nuxt-errors](../../nuxt-errors/SKILL.md)** - Error handlers
