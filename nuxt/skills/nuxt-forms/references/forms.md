# Form Patterns

## Which form pattern to use

| Pattern | Use for | Reference |
| --- | --- | --- |
| `XForm` (x-ui layer) | Admin / SaaS CRUD — single-page form that POSTs to an API endpoint backed by a repository / model | This file |
| `UForm` (Nuxt UI) + Zod schema | Public marketing flows — no backend repository / model, server route validates same schema | **[marketing-forms.md](./marketing-forms.md)** |
| `useFormBuilder` | Programmatically constructed forms with conditional fields, dynamic schemas | This file (below) |

Decision rule: do you have a Model and Repository for the entity being created/edited? → `XForm`. Is the form anonymous / public / one-shot? → `UForm` + `marketing-forms.md`. Is the form structure determined at runtime? → `useFormBuilder`.

If you find yourself wrapping `XForm` to disable the model/repository part, you actually want `UForm`. If you find yourself reimplementing `XForm`'s loading state on `UForm`, you actually want `XForm`. Don't fight the pattern.

## XForm Component

The XForm component from x-ui layer handles form state, submission, and validation:

```vue
<XForm
  v-slot="{ errors, hasErrors, loading }"
  url="/api/posts"
  method="POST"
  :data="formData"
  :waiting="waitingFor.posts.creating"
  @success="onSuccess"
  @error="onError"
  @before="onBefore"
  @after="onAfter"
  @finish="onFinish"
>
  <!-- Form content -->

  <UButton type="submit" :loading="loading" />
</XForm>
```

To submit through an action, pass `@submit` in place of `url` and `method`.

### Props

| Prop | Type | Description |
|------|------|-------------|
| `url` | `string` | API endpoint |
| `method` | `string` | HTTP method (POST, PUT, PATCH, DELETE) |
| `data` | `object` | Form data (reactive). Change its fields, never replace the object |
| `waiting` | `string \| string[]` | `useWait` key(s) to hold while submitting |
| `resetOnSuccess` | `boolean` | Reset form after success |

### Events

| Event | Payload | Description |
|-------|---------|-------------|
| `@submit` | `data` | Makes the submission itself (async), in place of `url` and `method` |
| `@before` | `{ data }` | Before API call |
| `@success` | `{ response, data }` | On successful response |
| `@error` | `{ error, data }` | On error response |
| `@after` | `{ data }` | After API call (success or error) |
| `@finish` | `{ data }` | After everything (cleanup) |

---

## Complete Form Example

```vue
<!-- app/components/Slideovers/CreatePostSlideover.vue -->
<script lang="ts" setup>
import createPostActionFactory from '~/features/posts/actions/create-post-action'
import type { CreatePostData } from '~/features/posts/mutations/create-post-mutation'

// Props & Emits
const props = defineProps<{ author?: Author }>()
const emits = defineEmits<{ close: [success: boolean] }>()

// Composables
const { waitingFor } = useWait()

// Refs
const authorEmail = ref(props.author?.email || '')
const existingAuthor = ref<Author>()

// Form data
const formData = ref<CreatePostData>({
  title: '',
  content: '',
  authorId: props.author?.ulid || '',
  publishedAt: '',
  isDraft: true,
})

// Watchers
watch(existingAuthor, (author) => {
  if (author) {
    formData.value.authorId = author.ulid
  }
})

// Methods
const createPostAction = createPostActionFactory()

const onSubmit = async (data: CreatePostData) => {
  return createPostAction(data)
}

const onSuccess = () => {
  emits('close', true)
}

const onError = ({ error }: { error: unknown }) => {
  // Error already handled by action
  // Additional handling if needed
}
</script>

<template>
  <USlideover title="Create Post">
    <template #body>
      <XForm
        v-slot="{ loading }"
        :data="formData"
        :waiting="waitingFor.posts.creating"
        @submit="onSubmit"
        @success="onSuccess"
        @error="onError"
      >
        <div class="space-y-4">
          <!-- Author lookup -->
          <AuthorEmailInput
            v-model:email="authorEmail"
            v-model:author="existingAuthor"
          />

          <!-- Title -->
          <UFormField label="Title" name="title">
            <UInput v-model="formData.title" />
          </UFormField>

          <!-- Content -->
          <UFormField label="Content" name="content">
            <UTextarea v-model="formData.content" :rows="3" />
          </UFormField>

          <!-- Publish date -->
          <UFormField label="Publish At" name="publishedAt">
            <UInput v-model="formData.publishedAt" type="datetime-local" />
          </UFormField>

          <!-- Options -->
          <UCheckbox v-model="formData.isDraft" label="Save as draft" />

          <!-- Buttons -->
          <div class="flex justify-end gap-2">
            <UButton variant="ghost" @click="emits('close', false)">
              Cancel
            </UButton>
            <UButton type="submit" label="Create Post" :loading="loading" />
          </div>
        </div>
      </XForm>
    </template>
  </USlideover>
</template>
```

---

## Validation Error Display

### Error Object Methods

`errors` comes from `XForm`'s slot, or from `form.errors` on a built form:

```typescript
// Check if field has errors
errors.has('email')        // boolean

// Get first error for field
errors.first('email')      // string, '' if none

// Get all errors for field
errors.get('email')        // string[], [] if none

// Check if any errors exist
errors.has()               // boolean

// Clear all errors
errors.clear()

// Clear specific field error
errors.clear('email')
```

### Display in Template

```vue
<!-- XForm puts the error on the UFormField with the same name -->
<UFormField label="Email" name="email">
  <UInput v-model="formData.email" />
</UFormField>

<!-- Manual error display -->
<div>
  <label>Email</label>
  <UInput v-model="formData.email" />
  <p v-if="errors.has('email')" class="text-error text-sm">
    {{ errors.first('email') }}
  </p>
</div>
```

---

## useFormBuilder (Alternative)

Fluent API for form configuration:

```typescript
const form = useFormBuilder<CreatePostData>()
  .post('/api/posts')
  .data({
    title: '',
    content: '',
    authorId: '',
    publishedAt: '',
    isDraft: true,
  })
  .waiting('posts.creating')
  .resetOnSuccess(true)
  .before(({ data }) => {
    // Transform data before submit
  })
  .success(({ response }) => {
    flash.success('Post created!')
    emits('close', true)
  })
  .error(({ error }) => {
    if (error instanceof ValidationError) {
      // Handle validation errors
    }
  })
  .build()

// Submit
await form.submit()

// Access state
form.loading()      // boolean
form.errors         // FormErrors
form.data           // reactive data
```

---

## Form Input Components

### Text Input

```vue
<UFormField label="Name" name="name">
  <UInput v-model="formData.name" placeholder="Enter name" />
</UFormField>
```

### Textarea

```vue
<UFormField label="Description" name="description">
  <UTextarea v-model="formData.description" :rows="4" />
</UFormField>
```

### Select

```vue
<UFormField label="Status" name="status">
  <USelect
    v-model="formData.status"
    :items="PostStatus.getConstants()"
    label-key="text"
  />
</UFormField>
```

### Checkbox

```vue
<UCheckbox v-model="formData.isDraft" label="Save as draft" />
```

### Date/Time

```vue
<UFormField label="Scheduled" name="scheduledAt">
  <UInput v-model="formData.scheduledAt" type="datetime-local" />
</UFormField>
```

### Custom Input Component

```vue
<!-- app/components/Form/AuthorEmailInput.vue -->
<script lang="ts" setup>
const email = defineModel<string>('email')
const author = defineModel<Author>('author')

const authorApi = useRepository('authors')
const searching = ref(false)
const results = shallowRef<Author[]>([])

const search = useDebounceFn(async () => {
  if (!email.value || email.value.length < 3) {
    results.value = []
    return
  }

  searching.value = true
  try {
    const { data } = await authorApi.search(email.value)
    results.value = data
  } finally {
    searching.value = false
  }
}, 300)

watch(email, search)

const selectAuthor = (a: Author) => {
  author.value = a
  email.value = a.email
  results.value = []
}
</script>

<template>
  <div>
    <UFormField label="Email" name="email">
      <UInput v-model="email" type="email" />
    </UFormField>

    <div v-if="results.length" class="mt-2 border rounded">
      <button
        v-for="a in results"
        :key="a.ulid"
        class="block w-full p-2 text-left hover:bg-elevated"
        @click="selectAuthor(a)"
      >
        {{ a.name }} ({{ a.email }})
      </button>
    </div>
  </div>
</template>
```

---

## Edit Form Pattern

```vue
<script lang="ts" setup>
const props = defineProps<{ post: Post }>()
const emits = defineEmits<{ close: [success: boolean] }>()

// Initialize form with existing data
const formData = ref<UpdatePostData>({
  title: props.post.title,
  content: props.post.content,
  isDraft: props.post.isDraft,
})

// Watch for prop changes: update the fields, as XForm keeps the object it was given
watch(() => props.post, (post) => {
  Object.assign(formData.value, {
    title: post.title,
    content: post.content,
    isDraft: post.isDraft,
  })
})

const updatePostAction = updatePostActionFactory()

const onSubmit = async (data: UpdatePostData) => {
  return updatePostAction(props.post.ulid, data)
}
</script>

<template>
  <USlideover title="Edit Post">
    <template #body>
      <XForm
        :data="formData"
        @submit="onSubmit"
        @success="emits('close', true)"
      >
        <!-- Form fields -->
      </XForm>
    </template>
  </USlideover>
</template>
```

---

## Naming Conventions

| Type | Convention |
|------|------------|
| Form data type | `Create{Entity}Data`, `Update{Entity}Data` |
| Form ref | `formRef` |
| Submit handler | `onSubmit` |
| Success handler | `onSuccess` |

---

## Related Skills

- **[nuxt-components](../../nuxt-components/SKILL.md)** - Component patterns
- **[nuxt-features](../../nuxt-features/SKILL.md)** - Actions for form submission
- **[nuxt-errors](../../nuxt-errors/SKILL.md)** - Error handling
