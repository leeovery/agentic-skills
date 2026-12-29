# Enum Patterns

## Base Enum Class

All enums extend `Enum` from the base layer:

```typescript
import Enum from '#layers/base/app/enums/enum'
```

### Core Methods

```typescript
// Create static enum value
static readonly Value = MyEnum.create('value')

// The same, with its own display text
static readonly Value = MyEnum.create('value', 'Display text')

// Coerce string to enum instance
static coerce(value: string): MyEnum

// Get all defined values, as plain objects
static getConstants(): { value: string, key: string, text: string }[]

// Instance comparison
instance.is(MyEnum.Value)

// Get raw value
instance.value  // string

// Get display text: the constant's name as a sentence, unless you gave your own
instance.text   // string
```

---

## Complete Enum Example

```typescript
// app/enums/PostStatus.ts
import type { BadgeProps } from '@nuxt/ui'
import Enum, { type EnumStoreObject } from '#layers/base/app/enums/enum'
import type { Castable } from '#layers/base/app/types'

export default class PostStatus extends Enum implements Castable {
  // Define all possible values
  static readonly Draft = PostStatus.create('draft')
  static readonly PendingReview = PostStatus.create('pending review', 'Awaiting review')
  static readonly Published = PostStatus.create('published')
  static readonly Archived = PostStatus.create('archived')

  // Required for model casting
  static cast(value: string | EnumStoreObject): PostStatus {
    return PostStatus.coerce(value)
  }

  // UI color mapping
  color(): BadgeProps['color'] {
    switch (this.value) {
      case 'draft':
        return 'neutral'
      case 'pending review':
        return 'warning'
      case 'published':
        return 'success'
      case 'archived':
        return 'error'
      default:
        return 'neutral'
    }
  }


  // Boolean helpers
  isEditable(): boolean {
    return this.is(PostStatus.Draft) || this.is(PostStatus.PendingReview)
  }

  isPublic(): boolean {
    return this.is(PostStatus.Published)
  }
}
```

---

## Castable Interface

Enums implement `Castable` for model integration:

```typescript
import type { Castable } from '#layers/base/app/types'

class PostStatus extends Enum implements Castable {
  // Static cast method - called by model hydration
  static cast(value: string | EnumStoreObject): PostStatus {
    return PostStatus.coerce(value)
  }
}
```

### In Models

```typescript
import PostStatus from '~/enums/PostStatus'

class Post extends Model {
  status: PostStatus

  public override casts(): Record<string, Castable> {
    return {
      status: PostStatus,  // Auto-casts string → PostStatus
    }
  }
}
```

---

## Behavior Methods

### Color Methods

Map enum values to UI colors:

```typescript
color(): BadgeProps['color'] {
  switch (this.value) {
    case 'pending': return 'warning'
    case 'active': return 'success'
    case 'failed': return 'error'
    default: return 'neutral'
  }
}
```

Colors align with Nuxt UI color scheme:
- `primary`, `secondary`
- `success`, `warning`, `error`, `info`
- `neutral`

### Icon Methods

Map enum values to icons:

```typescript
icon(): string {
  switch (this.value) {
    case 'pending': return 'i-heroicons-clock'
    case 'active': return 'i-heroicons-check-circle'
    case 'failed': return 'i-heroicons-x-circle'
    default: return 'i-heroicons-question-mark-circle'
  }
}
```

### Boolean Helpers

Add semantic checks:

```typescript
isPending(): boolean {
  return this.is(TaskStatus.Pending)
}

isCompleted(): boolean {
  return this.is(TaskStatus.Completed)
}

canBeEdited(): boolean {
  return this.is(TaskStatus.Pending) || this.is(TaskStatus.InProgress)
}
```

---

## Template Usage

### Badge Display

```vue
<UBadge :color="post.status.color()">
  {{ post.status.text }}
</UBadge>
```

### With Icon

```vue
<UBadge :color="post.status.color()">
  <UIcon :name="post.status.icon()" class="mr-1" />
  {{ post.status.text }}
</UBadge>
```

### Conditional Rendering

```vue
<template>
  <div v-if="post.status.isEditable()">
    <!-- Show editable UI -->
  </div>

  <UButton
    v-if="post.status.isEditable()"
    @click="publish"
  >
    Publish
  </UButton>
</template>
```

### Select Options

```vue
<USelect
  v-model="filters.status"
  :items="PostStatus.getConstants()"
  label-key="text"
  placeholder="Filter by status"
/>

<script setup lang="ts">
import PostStatus from '~/enums/PostStatus'
</script>
```

---

## Comparison Methods

### Single Comparison

```typescript
// Check if enum matches specific value
if (post.status.is(PostStatus.Published)) {
  // Handle published post
}
```

### Multiple Comparison

```typescript
// Check if enum is one of several values
const editableStatuses = [PostStatus.Draft, PostStatus.PendingReview]
if (editableStatuses.some(s => post.status.is(s))) {
  // Handle editable post
}

// Or add helper method
isEditable(): boolean {
  return [PostStatus.Draft, PostStatus.PendingReview].some(s => this.is(s))
}
```

---

## Static Methods

### Get All Values

```typescript
// Returns a plain object for each defined value
const allStatuses = PostStatus.getConstants()
// [{ value: 'draft', key: 'Draft', text: 'Draft' }, ...]
```

### Find by Value

```typescript
// Coerce string back to enum instance
const status = PostStatus.coerce('published')
status.is(PostStatus.Published)  // true
```

---

## More Enum Examples

### TaskStatus

```typescript
// app/enums/TaskStatus.ts
export default class TaskStatus extends Enum implements Castable {
  static readonly Pending = TaskStatus.create('pending')
  static readonly Scheduled = TaskStatus.create('scheduled')
  static readonly InProgress = TaskStatus.create('in_progress')
  static readonly Completed = TaskStatus.create('completed')
  static readonly Failed = TaskStatus.create('failed')

  static cast(value: string): TaskStatus {
    return TaskStatus.coerce(value)
  }

  color(): BadgeProps['color'] {
    switch (this.value) {
      case 'pending': return 'warning'
      case 'scheduled': return 'info'
      case 'in_progress': return 'primary'
      case 'completed': return 'success'
      case 'failed': return 'error'
      default: return 'neutral'
    }
  }
}
```

### NotificationStatus

```typescript
// app/enums/NotificationStatus.ts
export default class NotificationStatus extends Enum implements Castable {
  static readonly Pending = NotificationStatus.create('pending')
  static readonly Sent = NotificationStatus.create('sent')
  static readonly Delivered = NotificationStatus.create('delivered')
  static readonly Failed = NotificationStatus.create('failed')

  static cast(value: string): NotificationStatus {
    return NotificationStatus.coerce(value)
  }

  color(): BadgeProps['color'] {
    switch (this.value) {
      case 'pending': return 'warning'
      case 'sent': return 'info'
      case 'delivered': return 'success'
      case 'failed': return 'error'
      default: return 'neutral'
    }
  }

  wasSent(): boolean {
    return !this.is(NotificationStatus.Pending)
  }
}
```

---

## Directory Structure

```
app/
└── enums/
    ├── PostStatus.ts
    ├── TaskStatus.ts
    ├── CommentStatus.ts
    └── NotificationStatus.ts
```

---

## Naming Conventions

| Convention | Example |
|------------|---------|
| File name | PascalCase: `PostStatus.ts` |
| Class name | PascalCase: `PostStatus` |
| Static values | PascalCase: `Draft`, `InProgress` |
| String values | lowercase/snake: `'draft'`, `'in_progress'` |

---

## Related Skills

- **[nuxt-models](../../nuxt-models/SKILL.md)** - Using enums in models
- **[nuxt-components](../../nuxt-components/SKILL.md)** - Enum display patterns
