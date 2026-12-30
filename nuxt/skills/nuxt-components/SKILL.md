---
name: nuxt-components
description: Vue component patterns with Composition API and script setup, each component small and doing one job. Use when creating components, when a page or component grows long or takes on a second job, understanding script setup order convention, organizing component directories, or implementing component patterns like slideovers, modals, and tables.
---

# Nuxt Components

Vue 3 Composition API components with standardized organization and patterns.

## Core Concepts

**[components.md](references/components.md)** - Script setup order, patterns, organization

**[design-system-primitives.md](references/design-system-primitives.md)** - Building semantic layout/typography primitives (Display, MonoLabel, SectionMarker, PageSection, PageShell), the `tailwind-variants` (`tv()`) factory idiom for component variant APIs, composition rules, when to add a new primitive

## One Job per Component

A component does one job and is small enough to read whole. Front-end code drifts from that sooner than most, because the next feature always fits in the component that's already open.

- **A page lays out its parts** and hands each what it needs. How a part works stays in the part, in a file of its own named for it.
- **State lives in the part that uses it,** and moves up only as far as the parts that share it.
- **State that changes together is a composable, named for what it holds,** so the component reads as what it draws ([nuxt-composables](../nuxt-composables/SKILL.md)).
- **Flags that stand for one state are one state, with names.** `isChoosing`, `isConfirming` and `isDone` allow combinations that can't happen; one `step` typed as a union of the three doesn't.
- **What's worked out from values is a plain function in `utils/`:** filtering, sums, wording. It's tested with values, and nothing is mounted.
- **Split before the second job goes in, never after.** The signs: a comment heading a section of the template, state that only some of the template reads, a prop that switches what the component draws, a script that needs most of the sections below. Length is a sign too, never the place to cut: a part that has to be handed most of its parent's state isn't a job of its own.
- **Tests split with what they test.** Each part has its own test file, and the page's covers only how the parts work together.

**[component-shape.md](references/component-shape.md)** - A worked example, with each piece in its file. Read before writing a page with several parts, or splitting a component that has grown

## Directory Structure

```
components/
├── Common/       # Shared utilities (Copyable, LoadingLine)
├── Detail/       # Entity detail views (PostDetail)
├── Form/         # Reusable form inputs (AuthorSelect)
├── Modals/       # Confirmation/action modals
├── Nav/          # Navigation elements
├── Slideovers/   # Slideout panels (CreatePostSlideover)
├── TabSections/  # Tab content sections
└── Tables/       # Data tables (PostsTable)
```

## Script Setup Order

The order a script keeps, never a list to fill. Most components need four or five of these.

```vue
<script lang="ts" setup>
// 1. Imports
import createPostActionFactory from '~/features/posts/actions/create-post-action'

// 2. Props & Emits
const props = defineProps<{ author?: Author }>()
const emits = defineEmits<{ close: [success: boolean] }>()

// 3. Composables
const flash = useFlash()

// 4. Injections
const slideover = inject(SlideoverKey)

// 5. Refs
const formRef = useTemplateRef('formRef')

// 6. Toggles
const isOpen = ref(false)

// 7. Reactive props
const formData = ref<CreatePostData>({ title: '', content: '', authorId: '', publishedAt: '', isDraft: true })

// 8. Computed
const canSubmit = computed(() => formData.value.title && formData.value.content)

// 9. Fetch + queries
const { data: posts, refresh } = getPostsQuery(filters)

// 10. Builders (action/mutation factories)
const createPostAction = createPostActionFactory()

// 11. Watchers
watch(selectedAuthor, (a) => { formData.value.authorId = a?.ulid || '' })

// 12. Methods
const onSubmit = async (data: CreatePostData) => { await createPostAction(data) }

// 13. Real-time listeners
privateChannel(Posts).on(PostCreated, () => refresh())

// 14. Provides
provide(SlideoverKey, { isOpen })

// 15. Lifecycles
onMounted(() => { /* ... */ })
</script>
```
