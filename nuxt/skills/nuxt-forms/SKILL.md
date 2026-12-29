---
name: nuxt-forms
description: Form handling with XForm component and useFormBuilder. Use when creating forms, handling validation errors, managing form state, or building form-based slideovers and modals.
---

# Nuxt Forms

Form handling with XForm component and validation error display.

## Core Concepts

**[forms.md](references/forms.md)** - XForm, useFormBuilder, validation patterns (admin / SaaS app)

**[marketing-forms.md](references/marketing-forms.md)** - Public multi-step forms without XForm: Zod schemas shared between client + server (`shared/utils/`), Turnstile invisible-mode + token-await, honeypot + IP rate limiting, chip-toggle component pattern

## XForm Component

```vue
<XForm
  v-slot="{ loading }"
  :data="formData"
  :waiting="waitingFor.posts.creating"
  @submit="onSubmit"
  @success="onSuccess"
  @error="onError"
>
  <UFormField label="Title" name="title">
    <UInput v-model="formData.title" />
  </UFormField>

  <UButton type="submit" label="Create" :loading="loading" />
</XForm>
```

## Form Data Pattern

```typescript
const formData = ref<CreatePostData>({
  title: '',
  content: '',
  authorId: '',
  publishedAt: '',
  isDraft: true,
})

const onSubmit = async (data: CreatePostData) => {
  await createPostAction(data)
}

const onSuccess = () => {
  emits('close', true)
}
```

## Validation Errors

`XForm` shows each error on the `UFormField` with the same `name`. Its slot also gives you `errors`:

```typescript
// Access errors
errors.has('title')       // boolean
errors.first('title')     // string, '' if none
errors.get('title')       // string[], [] if none
errors.has()              // boolean: any error at all
```
