# Page Patterns

## File-Based Routing

Nuxt generates routes from the `pages/` directory structure:

| File | Route |
|------|-------|
| `pages/index.vue` | `/` |
| `pages/profile.vue` | `/profile` |
| `pages/posts/index.vue` | `/posts` |
| `pages/posts/[ulid].vue` | `/posts/:ulid` |
| `pages/auth/login.vue` | `/auth/login` |

### Dynamic Routes

```
pages/
├── posts/
│   ├── index.vue          # /posts
│   └── [ulid].vue         # /posts/:ulid
└── users/
    ├── index.vue          # /users
    └── [ulid]/
        ├── index.vue      # /users/:ulid
        └── edit.vue       # /users/:ulid/edit
```

---

## Page Meta

### Permissions

```typescript
// Single permission
definePageMeta({
  permissions: 'posts.list',
})

// Multiple permissions (any of)
definePageMeta({
  permissions: ['posts.list', 'users.list'],
})
```

### Layouts

```typescript
// Use specific layout
definePageMeta({
  layout: 'auth',
})

// Disable layout
definePageMeta({
  layout: false,
})
```

### Middleware

```typescript
// Apply middleware
definePageMeta({
  middleware: ['sanctum:auth', 'verified'],
})
```

---

## Complete List Page

```vue
<!-- app/pages/posts/index.vue -->
<script lang="ts" setup>
import { CreatePostSlideover, UpdatePostSlideover } from '#components'
import getPostsQueryFactory, { type GetPostsFilters } from '~/features/posts/queries/get-posts-query'
import deletePostActionFactory from '~/features/posts/actions/delete-post-action'
import { ListPosts, CreatePost } from '~/constants/permissions'
import PostStatus from '~/enums/PostStatus'
import type { TableRow } from '@nuxt/ui'

// Page meta
definePageMeta({
  permissions: ListPosts,
})

// Page header
const { setAppHeader } = useAppHeader()
setAppHeader({
  title: 'Posts',
  icon: 'lucide:file-text',
  // Optional: `subtitle` (trailing text after the title) and
  // `rightText` (muted text on the right of the header bar).
})

// Breadcrumbs
const { setBreadcrumbs } = useBreadcrumbs()
setBreadcrumbs([
  { label: 'Content' },
  { label: 'Posts' },
])

// Reactive filters
const { filters, hasFilters, resetFilters } = useReactiveFilters<GetPostsFilters>({
  status: undefined,
  isDraft: undefined,
  page: 1,
  size: 25,
}, {
  syncWithUrl: true,
})

// Query
const getPostsQuery = getPostsQueryFactory()
const { data: posts, refresh, isLoading, isFetching, pagination } = getPostsQuery(filters)

// Actions
const deletePostAction = deletePostActionFactory()

// Slideovers
const { openSlideover } = useSlideover()
const openCreateSlideover = () => openSlideover(CreatePostSlideover, {}, () => refresh())
const openUpdateSlideover = (post: Post) => openSlideover(UpdatePostSlideover, { post }, () => refresh())

// Permissions
const { can } = usePermissions()

// Delete handling
const deletePosts = async (items: Post[]) => {
  for (const post of items) {
    await deletePostAction(post)
  }
  refresh()
}

// Row actions
const tableRowActions = computed(() => (row: TableRow<Post>) => [
  { label: 'View post', to: `/posts/${row.original.ulid}` },
  { label: 'View author', to: `/users/${row.original.author.ulid}` },
  { label: 'Edit post', onSelect: () => openUpdateSlideover(row.original) },
  { label: 'Delete post', onSelect: () => deletePosts([row.original]) },
])
</script>

<template>
  <div>
    <!-- Toolbar -->
    <div class="flex items-center gap-4 mb-4">
      <UInput
        v-model="filters.search"
        placeholder="Search..."
        icon="i-heroicons-magnifying-glass"
      />

      <USelect
        v-model="filters.status"
        :items="PostStatus.getConstants()"
        placeholder="Status"
        label-key="text"
      />

      <UButton
        v-if="hasFilters"
        variant="ghost"
        @click="resetFilters"
      >
        Clear filters
      </UButton>

      <div class="flex-1" />

      <UButton
        v-if="can(CreatePost)"
        icon="i-heroicons-plus"
        label="Create Post"
        @click="openCreateSlideover()"
      />
    </div>

    <!-- Loading indicator -->
    <LoadingLine :fetching="isFetching" />

    <!-- Table -->
    <PostsTable
      :posts="posts ?? []"
      :loading="isLoading"
      :fetching="isFetching"
      :row-actions="tableRowActions"
      @delete="deletePosts"
    />

    <!-- Pagination -->
    <XPagination
      :filters="filters"
      :loading="isLoading"
      :pagination="pagination"
      class="mt-4"
    />
  </div>
</template>
```

---

## Complete Detail Page

```vue
<!-- app/pages/posts/[ulid].vue -->
<script lang="ts" setup>
import { UpdatePostSlideover } from '#components'
import getPostQueryFactory from '~/features/posts/queries/get-post-query'
import deletePostActionFactory from '~/features/posts/actions/delete-post-action'
import { Post } from '~/constants/channels'
import { PostUpdated } from '~/constants/events'
import { ShowPost, UpdatePost, DeletePost } from '~/constants/permissions'

// Page meta
definePageMeta({
  permissions: ShowPost,
})

// Route params
const route = useRoute()
const router = useRouter()
const ulid = computed(() => route.params.ulid as string)

// Query
const getPostQuery = getPostQueryFactory()
const { data: post, isLoading, refresh } = getPostQuery(ulid)

// Actions
const deletePostAction = deletePostActionFactory()

// Page header (reactive)
const { setAppHeader } = useAppHeader()
watch(post, (p) => {
  if (p) {
    setAppHeader({
      title: p.title,
      subtitle: p.author.name,
      icon: 'lucide:file-text',
    })
  }
}, { immediate: true })

// Breadcrumbs (reactive)
const { setBreadcrumbs } = useBreadcrumbs()
watch(post, (p) => {
  if (p) {
    setBreadcrumbs([
      { label: 'Content' },
      { label: 'Posts', to: '/posts' },
      { label: p.title },
    ])
  }
}, { immediate: true })

// Tabs
const tabs = computed(() => [
  { label: 'Details', slot: 'details' },
  {
    label: 'Comments',
    slot: 'comments',
    badge: post.value?.commentsCount,
  },
  {
    label: 'Tags',
    slot: 'tags',
    badge: post.value?.tagsCount,
  },
])

// Slideover
const { openSlideover } = useSlideover()
const openEditSlideover = () => {
  if (post.value) openSlideover(UpdatePostSlideover, { post: post.value }, () => refresh())
}

// Permissions
const { can } = usePermissions()

// Delete
const handleDelete = async () => {
  if (!post.value) return
  await deletePostAction(post.value)
  router.push('/posts')
}

// Real-time updates
const { privateChannel } = useRealtime()
privateChannel(Post, ulid.value).on(PostUpdated, () => refresh())
</script>

<template>
  <div>
    <!-- Loading -->
    <USkeleton v-if="isLoading" class="h-96" />

    <!-- Content -->
    <div v-else-if="post">
      <!-- Actions -->
      <div class="flex gap-2 mb-4">
        <UButton
          v-if="can(UpdatePost)"
          @click="openEditSlideover"
        >
          Edit
        </UButton>
        <UButton
          v-if="can(DeletePost)"
          color="error"
          @click="handleDelete"
        >
          Delete
        </UButton>
      </div>

      <!-- Tabs -->
      <UTabs :items="tabs">
        <template #details>
          <PostDetail :post="post" />
        </template>

        <template #comments>
          <PostCommentsTab :post="post" />
        </template>

        <template #tags>
          <PostTagsTab :post="post" />
        </template>
      </UTabs>
    </div>
  </div>
</template>
```

---

## Layouts

### Default Layout

```vue
<!-- app/layouts/default.vue -->
<script lang="ts" setup>
const { appHeader } = useAppHeader()  // undefined until a page sets it
const { breadcrumbs } = useBreadcrumbs()
</script>

<template>
  <div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 border-r">
      <Sidebar />
    </aside>

    <!-- Main content -->
    <main class="flex-1">
      <!-- Header -->
      <header class="border-b p-4">
        <div class="flex items-center gap-2">
          <UIcon v-if="appHeader?.icon" :name="toValue(appHeader.icon)" />
          <h1 class="text-xl font-semibold">{{ toValue(appHeader?.title) }}</h1>
        </div>
        <p v-if="appHeader?.subtitle" class="text-sm text-muted">
          {{ toValue(appHeader.subtitle) }}
        </p>
        <UBreadcrumb :items="breadcrumbs" class="mt-2" />
      </header>

      <!-- Page content -->
      <div class="p-4">
        <slot />
      </div>
    </main>
  </div>
</template>
```

### Auth Layout

```vue
<!-- app/layouts/auth.vue -->
<template>
  <div class="min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md">
      <slot />
    </div>
  </div>
</template>
```

---

## Navigation Helpers

### useAppHeader

```typescript
const { setAppHeader, appHeader } = useAppHeader()

setAppHeader({
  title: 'Posts',
  subtitle: 'Manage your posts',
  icon: 'lucide:file-text',
})
```

### useBreadcrumbs

```typescript
const { setBreadcrumbs, breadcrumbs } = useBreadcrumbs()

setBreadcrumbs([
  { label: 'Content' },
  { label: 'Posts', to: '/posts' },
  { label: 'My Post' },
])
```

---

## Redirect Page

```vue
<!-- app/pages/index.vue -->
<script lang="ts" setup>
// Redirect to posts on root
definePageMeta({
  redirect: '/posts',
})
</script>
```

---

## Login Page

```vue
<!-- app/pages/auth/login.vue -->
<script lang="ts" setup>
definePageMeta({
  layout: 'auth',
  middleware: 'sanctum:guest',  // Only for unauthenticated
})

const { login } = useSanctumAuth()
const router = useRouter()

const credentials = ref({
  email: '',
  password: '',
})

const onSubmit = async () => {
  await login(credentials.value)
  router.push('/')
}
</script>

<template>
  <XCard class="p-4">
    <h1 class="mb-4 text-lg font-semibold">Login</h1>
    <form @submit.prevent="onSubmit">
      <UFormField label="Email" name="email">
        <UInput v-model="credentials.email" type="email" />
      </UFormField>

      <UFormField label="Password" name="password">
        <UInput v-model="credentials.password" type="password" />
      </UFormField>

      <UButton type="submit" class="w-full mt-4">
        Login
      </UButton>
    </form>
  </XCard>
</template>
```

---

## Naming Conventions

| File | Convention |
|------|------------|
| List pages | `index.vue` in resource folder |
| Detail pages | `[param].vue` with param name |
| Nested routes | Folder structure matches URL |
| Layouts | kebab-case in `layouts/` |

---

## Related Skills

- **[nuxt-auth](../../nuxt-auth/SKILL.md)** - Page authorization
- **[nuxt-components](../../nuxt-components/SKILL.md)** - Component patterns
- **[nuxt-features](../../nuxt-features/SKILL.md)** - Queries for pages
