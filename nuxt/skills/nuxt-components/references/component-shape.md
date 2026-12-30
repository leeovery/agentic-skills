# The Shape of a Component

The example is a page of posts: filters, a table whose rows can be selected, and a bar that says what's selected and deletes it.

Written as one component, it holds the filters' markup, the columns, the selection, the working out and the bar, and every later feature lands in the same file. Each of those is a job, so each is a part.

## The page lays out its parts

```vue
<!-- app/pages/posts/index.vue -->
<script lang="ts" setup>
import getPostsQueryFactory, { type GetPostsFilters } from '~/features/posts/queries/get-posts-query'
import deletePostActionFactory from '~/features/posts/actions/delete-post-action'

const { filters } = useReactiveFilters<GetPostsFilters>({ page: 1, size: 25 })
const selected = ref<Post[]>([])

const getPostsQuery = getPostsQueryFactory()
const { data: posts, refresh, isLoading } = getPostsQuery(filters)

const deletePostAction = deletePostActionFactory()

const deletePosts = async (items: Post[]) => {
  for (const post of items) {
    await deletePostAction(post)
  }

  refresh()
}
</script>

<template>
  <div>
    <PostsFilters :filters="filters" />
    <PostsTable :posts="posts ?? []" :loading="isLoading" @select="selected = $event" />
    <SelectedPostsBar :posts="selected" @delete="deletePosts" />
  </div>
</template>
```

It says what's on the page and nothing of how any of it works. The filters and the selection are here because more than one part needs them.

## A part does one thing

```vue
<!-- app/components/Tables/SelectedPostsBar.vue -->
<script lang="ts" setup>
const props = defineProps<{ posts: Post[] }>()
const emits = defineEmits<{ delete: [posts: Post[]] }>()

const minutes = computed(() => readingMinutes(props.posts))
</script>

<template>
  <div v-if="posts.length" role="status">
    {{ posts.length }} selected, {{ minutes }} min to read
    <UButton color="error" label="Delete" @click="emits('delete', posts)" />
  </div>
</template>
```

## What's worked out is a plain function

```typescript
// app/utils/reading-minutes.ts
const WORDS_A_MINUTE = 200

export const readingMinutes = (posts: Pick<Post, 'content'>[]): number => {
  const words = posts.flatMap(post => post.content.split(/\s+/).filter(Boolean))

  return Math.ceil(words.length / WORDS_A_MINUTE)
}
```

It's tested with values alone, with nothing mounted:

```typescript
test('rounds a part of a minute up', () => {
  expect(readingMinutes([{ content: 'word '.repeat(201) }])).toBe(2)
})
```

## Where not to cut

A part handed most of its parent's state, or one that makes sense only beside the line it was cut from, is the same job in two files. Put it back, and look for the job again.
