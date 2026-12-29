---
name: nuxt-errors
description: Error handling with error classes, handlers, and interceptors. Use when handling API errors, displaying validation errors, configuring error handlers, or implementing error interceptors.
---

# Nuxt Error Handling

Centralized error handling with typed error classes and configurable handlers.

## Core Concepts

**[errors.md](references/errors.md)** - Error classes, handlers, interceptors

## Error Classes

```typescript
import { ValidationError } from '#layers/base/app/errors/validation-error'
import { ConflictError } from '#layers/base/app/errors/conflict-error'
import { TooManyRequestsError } from '#layers/base/app/errors/too-many-requests-error'

// ValidationError (422)
if (error instanceof ValidationError) {
  error.errors    // Record<string, string[]>
  error.message   // string
  error.mapToFormErrors()  // FormError[]
}
```

## Error Handlers Configuration

The layers already handle 401, 403, 404, 409, 422, 429 and 500. An app sets only what differs:

```typescript
// app/app.config.ts
export default defineAppConfig({
  errorHandlers: {
    404: '/not-found',                                             // A path in place of the layer's path
    503: async ({ flash }) => flash.info('Down for maintenance'),  // A code no layer handles
  },
})
```

Never write a function for a code the layers handle: Nuxt calls it while merging `app.config.ts`, and the handler is lost.

## Action Error Handling

```typescript
const { handleActionError } = useHandleActionError()

try {
  await createPost(data)
} catch (error) {
  throw handleActionError(error, {
    entity: 'post',
    operation: 'create',
  })
}
// Shows: "Failed to create post. [error details]"
```
