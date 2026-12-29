# Nuxt Layers Architecture

## Overview

The layer system provides shared functionality across Nuxt applications. Layers extend each other in a stack:

```
Your App
    ↓ extends
x-ui          → Extended UI components
    ↓ extends
nuxt-ui       → UI primitives + overlay management
    ↓ extends
base          → Core infrastructure
```

## Base Layer (`/nuxt-layers/base`)

Foundation layer providing core patterns and utilities.

### Composables (23 total)

| Composable | Purpose |
|------------|---------|
| `useRepository(name)` | Get typed repository instance |
| `useQuery(key, fetcher, options)` | Cached async data fetching |
| `useFilterQuery(key, fetcher, filters)` | Reactive filtered queries |
| `useWait()` | Global loading state management |
| `useFlash()` | Toast notification system |
| `usePermissions()` | Permission checking (can/cannot) |
| `useForm(url, method, data)` | Form state management |
| `useFormBuilder()` | Fluent form configuration |
| `useReactiveFilters(defaults)` | URL-synced reactive filters |
| `useRealtime()` | WebSocket channel subscriptions |
| `useShadowCache()` | In-memory LRU cache with TTL |
| `useErrorHandler()` | Centralized error handling |
| `useCreateContext()` | Typed Vue context creation |
| `useJsonSpec()` | JSON:API query builder |

### Models & Repositories

```typescript
// Model base class
import Model from '#layers/base/app/models/Model'

// Repository base class
import { BaseRepository } from '#layers/base/app/repositories/base-repository'
import ModelHydrator from '#layers/base/app/repositories/hydrators/model-hydrator'
```

### Error Classes

```typescript
import { ValidationError } from '#layers/base/app/errors/validation-error'
import { ConflictError } from '#layers/base/app/errors/conflict-error'
import { TooManyRequestsError } from '#layers/base/app/errors/too-many-requests-error'
```

### Type Definitions

```typescript
import type {
  Castable,
  DataResponse,
  CollectionResponse,
  PaginatedResponse,
  GenericQueryParams,
  Filters,
} from '#layers/base/app/types'
```

### Utilities (49 functions)

Auto-imported, one function to a file, in folders by category:

| Category | Examples |
|----------|----------|
| Array | `wrap`, `uniqueOnly`, `groupBy` |
| String | `capitalize`, `truncateMiddle`, `formatBytes` |
| Object | `pick`, `combine`, `transformKeys`, `removeEmptyProperties` |
| Async | `waitUntil` |
| Date | `formatDate` |

### App Config Extensions

Base layer expects these in your `app/app.config.ts`:

```typescript
export default defineAppConfig({
  // Repository registration
  repositories: {
    posts: PostRepository,
    authors: AuthorRepository,
  },

  // HTTP interceptors
  interceptors: {
    request: [appendSourceInterceptor],
    response: [errorHandlerInterceptor],
  },

  // Error handlers, for codes the layers don't handle
  errorHandlers: {
    503: async ({ flash }) => flash.info('Down for maintenance'),
  },

  // Permission system config
  permissions: {
    globalMiddleware: true,
  },

  // Shadow cache settings
  shadowCache: {
    sweepMaxEntries: 500,
    sweepIdleExpire: 60 * 60 * 1000,
  },
})
```

The layers already handle the usual error codes. Read [nuxt-errors](../../nuxt-errors/SKILL.md) before setting one.

### Start-up Plugins

Base leaves the API client and the toasts for the app to register. Without the first, repositories send requests to the app's own address. Without the second, `useFlash()` shows nothing.

```typescript
// app/plugins/fetch.ts
import { registerFetchProvider } from '#layers/base/app/runtime/fetch'

export default defineNuxtPlugin(() => {
  // Sanctum's client sends requests to `sanctum.baseUrl`
  registerFetchProvider(10, () => useSanctumClient())
})
```

```typescript
// app/plugins/flash.ts
export default defineNuxtPlugin(() => {
  const toast = useToast()

  useFlash().registerFlasher({
    success: message => toast.add({ ...message, color: 'success' }),
    error: message => toast.add({ ...message, color: 'error' }),
    info: message => toast.add({ ...message, color: 'info' }),
    warning: message => toast.add({ ...message, color: 'warning' }),
    clear: id => toast.remove(id),
    clearAll: () => toast.clear(),
  })
})
```

Toasts also need `<UApp>` in `app.vue`. Validation errors need a third plugin: see [nuxt-errors](../../nuxt-errors/SKILL.md).

### Runtime Config

Environment variable mapping:

```bash
# Per-repository API base URLs
NUXT_PUBLIC_REPOSITORIES_POSTS_FETCH_OPTIONS_BASE_URL=https://api.example.com
NUXT_PUBLIC_REPOSITORIES_AUTHORS_FETCH_OPTIONS_BASE_URL=https://api.example.com

# Global settings
NUXT_PUBLIC_APP_URL=https://app.example.com
NUXT_PUBLIC_API_URL=https://api.example.com
```

---

## Nuxt-UI Layer (`/nuxt-layers/nuxt-ui`)

UI primitives built on Nuxt UI.

### Composables (9 total)

| Composable | Purpose |
|------------|---------|
| `useModal()` | Programmatic modal control |
| `useSlideover()` | Drawer/panel management |
| `useConfirmationToast()` | Toast with confirm/cancel |
| `useOverlayManager()` | Stack management for overlays |
| `useTabs()` | Tab state with badges |
| `useDropdown()` | Dropdown with conditions |
| `useAppHeader()` | App header state |
| `useBreadcrumbs()` | Breadcrumb navigation |
| `useNavigation()` | Navigation utilities |

### Modal Usage

```typescript
import { DeletePostModal } from '#components'

const { openModal } = useModal()

// Open with props, and run a callback when it closes with a truthy value
openModal(DeletePostModal, { post }, () => refresh())
```

### Slideover Usage

```typescript
import { CreatePostSlideover, UpdatePostSlideover } from '#components'

const { openSlideover } = useSlideover()

// Open slideover
openSlideover(CreatePostSlideover)
openSlideover(UpdatePostSlideover, { post: selectedPost }, () => refresh())
```

Nuxt UI renders what you open, so don't also put the modal or slideover in the page's template.

### Confirmation Toast

```typescript
const { trigger } = useConfirmationToast()

trigger({
  title: 'Delete Post?',
  description: 'This action cannot be undone.',
  confirmLabel: 'Delete',
  cancelLabel: 'Cancel',
  onConfirm: async () => {
    await deletePostAction(post)
  },
})
```

### Components

| Component | Purpose |
|-----------|---------|
| `Copyable` | Copy text to clipboard |
| `SearchInput` | Debounced search input |
| `SearchSelect` | Searchable dropdown |
| `Rating` | Star rating display/input |
| `LoadingLine` | Progress indicator |
| `Tooltipable` | Tooltip wrapper |

---

## X-UI Layer (`/nuxt-layers/x-ui`)

Extended UI components for applications.

### Components

| Component | Purpose |
|-----------|---------|
| `XTable` | Advanced table with TanStack Table |
| `XForm` | Form wrapper with validation |
| `XSlideover` | Enhanced slideover |
| `XCard` | Card container |
| `XActionDropdown` | Action button dropdown |
| `XPagination` | Pagination controls |
| `XDrillDownList` | Hierarchical navigation |
| `XDrillDownSelector` | Multi-level selector |

### XTable Usage

```vue
<XTable
  :data="posts"
  :columns="columns"
  :loading="isLoading"
  :fetching="isFetching"
  :row-actions="rowActions"
  row-id="ulid"
  clickable
  @click="handleRowClick"
/>
```

### XForm Usage

```vue
<XForm
  v-slot="{ loading }"
  :data="formData"
  :waiting="waitingFor.posts.creating"
  @submit="onSubmit"
  @success="onSuccess"
  @error="onError"
>
  <!-- Form fields -->
  <UButton type="submit" label="Create" :loading="loading" />
</XForm>
```

---

## Layer Configuration

### nuxt.config.ts Pattern

```typescript
// In your app's nuxt.config.ts
export default defineNuxtConfig({
  // Extend layers (order matters - the first wins when two define the same thing)
  extends: [
    '../../../nuxt-layers/base',
    '../../../nuxt-layers/nuxt-ui',
    '../../../nuxt-layers/x-ui',
  ],

  // SPA mode
  ssr: false,

  // Components without path prefix
  components: [{ path: 'components', pathPrefix: false }],

  // Modules
  modules: [
    'nuxt-auth-sanctum',
    '@nuxt/ui',
  ],
})
```

### Module Augmentation

Each layer declares TypeScript module augmentations:

```typescript
// In layer's app/app.config.ts
declare module 'nuxt/schema' {
  interface AppConfigInput {
    repositories?: Record<string, RepositoryClass>
    errorHandlers?: Record<number, ErrorHandler>
  }
}
```

---

## Creating New Layers

### Layer Structure

```
my-layer/
├── app/
│   ├── composables/     # Auto-imported
│   ├── components/      # Auto-imported
│   ├── utils/           # Auto-imported
│   ├── types/
│   └── app.config.ts
├── nuxt.config.ts
└── package.json
```

### Layer nuxt.config.ts

```typescript
export default defineNuxtConfig({
  // The name in `#layers/my-layer`
  $meta: { name: 'my-layer' },

  // Can extend other layers
  extends: ['../base'],

  // Auto-import directories, relative to app/
  imports: {
    dirs: ['composables', 'utils'],
  },

  // Component configuration, relative to app/
  components: [
    { path: 'components', pathPrefix: false },
  ],
})
```

Without `$meta.name`, a layer brought in by `extends` has no `#layers/` alias.

### Publishing Layers

Layers can be:
1. **Local paths** - `../../../nuxt-layers/base`
2. **npm packages** - `@org/nuxt-layer-base`
3. **GitHub** - `github:org/nuxt-layers/base#v4.0.0`

---

## Common Patterns

### Accessing Layer Composables

All composables are auto-imported:

```typescript
// No import needed - auto-imported from layers
const postApi = useRepository('posts')
const { start, stop, waitingFor } = useWait()
const flash = useFlash()
const { can, cannot } = usePermissions()
```

### Overriding Layer Components

Components in your app override layer components with the same name:

```
layers/x-ui/app/components/XTable.vue    # Default
app/components/XTable.vue                 # Your override (takes precedence)
```

### Extending Layer Composables

```typescript
// Wrap a layer composable with additional logic
export function useExtendedFlash() {
  const flash = useFlash()

  return {
    ...flash,
    successWithSound: (message: string) => {
      playSound('success')
      flash.success(message)
    },
  }
}
```
