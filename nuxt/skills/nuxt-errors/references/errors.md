# Error Handling Patterns

## Error Classes

### Base Error Class

```typescript
// From #layers/base/app/errors/response-error.ts
export class ErrorResponse<T = any> {
  constructor(
    public response: FetchResponse<T>,
    public status: number
  ) {}
}
```

### ValidationError (422)

```typescript
// From #layers/base/app/errors/validation-error.ts
export class ValidationError<T = any> extends ErrorResponse<T> {
  public errors: Record<string, string[]>
  public message: string

  // Map to form errors format: the first message for each field
  mapToFormErrors(): FormError[]
}
```

It reads the errors out of the response with a transformer, and throws if there isn't one. Set it once, in a plugin:

```typescript
// app/plugins/errors.ts
import { ValidationError } from '#layers/base/app/errors/validation-error'

export default defineNuxtPlugin(() => {
  ValidationError.setValidationErrorsTransformer(response => ({
    message: response._data?.message ?? '',
    errors: response._data?.errors ?? {},
  }))
})
```

Usage:

```typescript
if (error instanceof ValidationError) {
  // Access error details
  error.message              // "The given data was invalid."
  error.errors               // { email: ['The email has already been taken.'] }
  error.errors.email         // ['The email has already been taken.']

  // Map to form errors
  const formErrors = error.mapToFormErrors()
  // [{ name: 'email', message: 'The email has already been taken.' }]
}
```

### ConflictError (409)

```typescript
// From #layers/base/app/errors/conflict-error.ts
export class ConflictError<T = any> extends ErrorResponse<T> {}
```

### TooManyRequestsError (429)

```typescript
// From #layers/base/app/errors/too-many-requests-error.ts
export class TooManyRequestsError<T = any> extends ErrorResponse<T> {
  public url: string
  public retryAfter: number | null
}
```

---

## Error Handler Configuration

The layers already handle these codes:

| Code | What the layers do |
|------|--------------------|
| 401 | Say the session expired, in a toast. The auth module deals with the session |
| 403, 404, 500 | Go to `/errors/403`, `/errors/404` or `/errors/500`, pages the layers have |
| 409 | Throw `ConflictError` |
| 422 | Throw `ValidationError`, which forms rely on to show each field's error |
| 429 | Throw `TooManyRequestsError` |

An app sets only what differs: a path for a code whose layer value is a path, or a function for a code no layer handles.

```typescript
// app/app.config.ts
export default defineAppConfig({
  errorHandlers: {
    // 404: a path in place of the layer's path
    404: '/not-found',

    // 503: a code no layer handles
    503: async ({ flash }) => {
      flash.info('Down for maintenance', 'Please try again in a few minutes.')
    },
  },
})
```

Never write a function for a code in the table. Nuxt calls a function in `app.config.ts` while merging, when a layer has already set its key, and keeps what it returns, so the handler is lost. An app that truly needs its own 401 or 422 needs the change made in the layer.

### Handler Signature

```typescript
type ErrorHandler = string | ((context: {
  app: NuxtApp
  response: FetchResponse
  flash: Flash
}) => Promise<any>)

// String = redirect path
// Promise.reject() = throw error
// Promise.resolve() = handled, continue
```

---

## Response Interceptors

```typescript
// app/interceptors/response/error-handler.ts
import type { NuxtApp } from '#app'
import type { FetchContext } from 'ofetch'
import type { InterceptorResult } from '#layers/base/app/types/interceptors'

export default async function handleResponseErrors(
  app: NuxtApp,
  { response }: FetchContext
): Promise<InterceptorResult> {
  const { handleError } = useErrorHandler()

  if (response) {
    return handleError(response)
  }
}
```

### Registration

```typescript
// app/app.config.ts
import errorHandler from '~/interceptors/response/error-handler'

export default defineAppConfig({
  interceptors: {
    response: [errorHandler],
  },
})
```

---

## useHandleActionError

Standardized action error handling:

```typescript
// app/composables/useHandleActionError.ts
import { ConflictError } from '#layers/base/app/errors/conflict-error'
import { TooManyRequestsError } from '#layers/base/app/errors/too-many-requests-error'
import { ValidationError } from '#layers/base/app/errors/validation-error'

export function useHandleActionError() {
  const flash = useFlash()

  const handleActionError = (
    error: unknown,
    context: { entity: string; operation: string }
  ) => {
    const message = `Failed to ${context.operation} ${context.entity}.`

    if (error instanceof ValidationError) {
      flash.error(message, error.message)
    } else if (error instanceof ConflictError) {
      flash.error(message, 'A conflict occurred. Please refresh and try again.')
    } else if (error instanceof TooManyRequestsError) {
      flash.error(message, 'Too many requests. Please wait and try again.')
    } else {
      flash.error(message, 'An unexpected error occurred.')
    }

    return error  // Re-throw for further handling
  }

  return { handleActionError }
}
```

### Usage in Actions

```typescript
export default function createPostActionFactory() {
  const createPost = createPostMutationFactory()
  const flash = useFlash()
  const { handleActionError } = useHandleActionError()

  return async (data: CreatePostData): Promise<Post> => {
    try {
      const post = await createPost(data)
      flash.success('Post created successfully.')
      return post
    } catch (error) {
      throw handleActionError(error, {
        entity: 'post',
        operation: 'create',
      })
    }
  }
}
```

---

## Form Error Display

### In XForm Component

```vue
<template>
  <XForm url="/api/users" method="POST" :data="formData" @error="onError">
    <!-- XForm puts the error for `email` on the field with that name -->
    <UFormField label="Email" name="email">
      <UInput v-model="formData.email" />
    </UFormField>
  </XForm>
</template>
```

### Manual Error Handling

```typescript
const onError = ({ error }: { error: unknown }) => {
  if (error instanceof ValidationError) {
    // Errors automatically mapped to form fields
    // Or read them from `error.errors`
  }
}
```

---

## Error Boundaries

### Global Error Page

```vue
<!-- app/error.vue -->
<script setup lang="ts">
import type { NuxtError } from '#app'

const props = defineProps<{ error: NuxtError }>()

const handleError = () => clearError({ redirect: '/' })
</script>

<template>
  <div class="min-h-screen flex items-center justify-center">
    <div class="text-center">
      <h1 class="text-4xl font-bold">{{ error.status }}</h1>
      <p class="mt-2">{{ error.message }}</p>
      <UButton @click="handleError" class="mt-4">
        Go Home
      </UButton>
    </div>
  </div>
</template>
```

### Throw Errors in Pages

```typescript
// In page component
if (!data.value) {
  throw createError({
    status: 404,
    message: 'Post not found',
  })
}
```

---

## Custom Error Classes

```typescript
// app/errors/BusinessError.ts
export class BusinessError extends Error {
  constructor(
    message: string,
    public code: string,
    public details?: Record<string, any>
  ) {
    super(message)
    this.name = 'BusinessError'
  }
}

// Usage
throw new BusinessError(
  'Post cannot be deleted',
  'POST_HAS_ACTIVE_COMMENTS',
  { commentCount: 3 }
)
```

---

## Error Logging

```typescript
// In action or composable
const { handleActionError } = useHandleActionError()

try {
  await riskyOperation()
} catch (error) {
  // Log error for debugging
  console.error('Operation failed:', error)

  // Handle for user
  throw handleActionError(error, {
    entity: 'operation',
    operation: 'perform',
  })
}
```

---

## Best Practices

### 1. Always Use Typed Errors

```typescript
// DON'T
catch (error) {
  if (error.status === 422) { ... }
}

// DO
catch (error) {
  if (error instanceof ValidationError) { ... }
}
```

### 2. Handle in Actions, Not Mutations

```typescript
// Mutation: throw error
async (data) => {
  const result = await api.create(data)
  return result
}

// Action: handle error
async (data) => {
  try {
    return await mutation(data)
  } catch (error) {
    throw handleActionError(error, context)
  }
}
```

### 3. User-Friendly Messages

```typescript
// DON'T
flash.error(error.message)

// DO
flash.error('Failed to create post.', error.message)
```

### 4. Leave the Layers' Codes to the Layers

```typescript
// DON'T: Nuxt calls this while merging, and forms lose their errors
errorHandlers: {
  422: async ({ response }) => Promise.reject(new ValidationError(response)),
}

// DO: a function only for a code no layer handles
errorHandlers: {
  503: async ({ flash }) => flash.info('Down for maintenance'),
}
```

---

## Related Skills

- **[nuxt-config](../../nuxt-config/SKILL.md)** - Error handler configuration
- **[nuxt-features](../../nuxt-features/SKILL.md)** - Error handling in actions
- **[nuxt-forms](../../nuxt-forms/SKILL.md)** - Validation error display
