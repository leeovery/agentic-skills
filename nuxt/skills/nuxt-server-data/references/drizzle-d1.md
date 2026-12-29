# Drizzle ORM on D1

Drizzle is a TypeScript-first SQL toolkit. With NuxtHub + D1 you get:

- Schema-in-TypeScript that generates SQL migrations
- Type-safe queries (no string SQL except for the rare `sql\`\``)
- The `db` query handle auto-imported into all server code

This file covers schema definition, query patterns, and Drizzle idioms that matter for D1 specifically.

## Schema definition

Place schemas in `server/db/schema.ts`. NuxtHub picks them up via the `@nuxthub/db` re-export.

```typescript
// server/db/schema.ts
import { sql } from 'drizzle-orm'
import { sqliteTable, text, integer } from 'drizzle-orm/sqlite-core'

export const users = sqliteTable('users', {
  id:          integer('id').primaryKey({ autoIncrement: true }),
  email:       text('email').notNull()
})

export const submissions = sqliteTable('submissions', {
  id:          text('id').primaryKey(),
  createdAt:   text('created_at').notNull().default(sql`(datetime('now'))`),

  // Foreign keys — `int` references the type in TypeScript, the SQL is
  // generated for you (`REFERENCES users(id) ON DELETE CASCADE`)
  userId:      integer('user_id').references(() => users.id, { onDelete: 'cascade' }),

  // JSON columns — D1 / SQLite store as text, Drizzle handles parse/stringify
  socials:     text('socials', { mode: 'json' }).$type<Record<string, string>>(),
  preferences: text('preferences', { mode: 'json' }).$type<string[]>(),

  // Constraints
  status:      text('status').notNull().default('new'),
  name:        text('name').notNull(),
  email:       text('email').notNull(),

  // Numbers
  score:       integer('score')
})
```

### Conventions

- **Table names**: `snake_case` plural (`submissions`, `team_members`)
- **Column names**: `snake_case` in SQL, `camelCase` in TypeScript — Drizzle handles the mapping via the first argument to the column builder
- **`id` always primary key** — choose `text('id').primaryKey()` for UUIDs or `integer('id').primaryKey({ autoIncrement: true })` for sequential
- **Timestamps as text via `datetime('now')`** — SQLite has no native datetime; `text` + `datetime('now')` is the idiomatic SQLite pattern and works with Drizzle's `sql\`(datetime('now'))\`` default

### JSON columns

The killer feature for keeping a schema sane:

```typescript
socials: text('socials', { mode: 'json' }).$type<Record<string, string>>()
preferences: text('preferences', { mode: 'json' }).$type<string[]>()
```

`mode: 'json'` makes Drizzle stringify on write and parse on read. `$type<…>()` adds the TypeScript type. On disk it's a `TEXT` column with JSON contents.

Use for: small structured data (≤10 KB), denormalised arrays/maps, anything you'd otherwise model as a join table for the sake of "purity" but never actually query into.

**Don't** use JSON columns for: data you need to filter or sort by (use a normal column), data near 2 MB (D1's limit for a row).

### Defaults

| Pattern | Use |
| --- | --- |
| `.default('new')` | Static scalar default |
| `.default(sql\`(datetime('now'))\`)` | Computed at insert time (timestamps) |
| `.$defaultFn(() => crypto.randomUUID())` | Computed in JavaScript at insert time |

`$defaultFn` runs in Drizzle, not SQL. Use it for IDs/UUIDs where the function isn't representable in SQL.

## Querying

`db` is auto-imported. The named tables are imported from `../db/schema`.

```typescript
import { submissions } from '../db/schema'
import { and, eq, gt, sql } from 'drizzle-orm'

// SELECT
const rows = await db.select().from(submissions).where(eq(submissions.email, 'a@b.com'))

// SELECT specific columns
const rows = await db
  .select({ id: submissions.id, name: submissions.name })
  .from(submissions)

// INSERT
await db.insert(submissions).values({
  id: crypto.randomUUID(),
  name: data.name,
  email: data.email,
  preferences: data.preferences  // JSON column — array passes through
})

// UPDATE
await db.update(submissions)
  .set({ status: 'reviewed' })
  .where(eq(submissions.id, id))

// DELETE
await db.delete(submissions).where(eq(submissions.id, id))

// COUNT (helper on the db handle, returns a number)
const count = await db.$count(submissions, eq(submissions.status, 'new'))
```

### Operators

```typescript
import { eq, ne, gt, gte, lt, lte, and, or, not, inArray, like, ilike, isNull, isNotNull, between, sql } from 'drizzle-orm'

// Compound predicates
where(and(
  eq(submissions.status, 'new'),
  gt(submissions.createdAt, sql`datetime('now', '-1 hour')`)
))

// IN
where(inArray(submissions.status, ['new', 'reviewed']))

// LIKE
where(like(submissions.email, '%@example.com'))
```

Always use the operator helpers, not template-string SQL. They're typed against the column types — passing a string to `gt(submissions.createdAt, ...)` errors at compile time if the column is an integer.

### Raw SQL — when justified

`sql` template tag is the escape hatch:

```typescript
// Computed expressions that operators don't cover
gt(submissions.createdAt, sql`datetime('now', '-1 hour')`)

// Aggregate counts
const [row] = await db.select({ count: sql<number>`count(*)` }).from(submissions)
```

Anything more complex than this — joins with conditional logic, recursive CTEs — keep weighing whether a raw `sql\`\`` block is clearer or whether two simpler queries + JavaScript do the job. D1 is fast for simple queries; complex ones are where you get bitten by edge runtime limits.

### Joins

```typescript
const result = await db
  .select({
    submission: submissions,
    user: users
  })
  .from(submissions)
  .innerJoin(users, eq(submissions.userId, users.id))
  .where(eq(submissions.status, 'new'))
```

Each row of the result has the shape `{ submission: <Submission>, user: <User> }` — Drizzle namespaces by table to avoid column name collisions.

## Inferred row types

Drizzle generates a TypeScript type from the schema. Use it for function signatures so server utilities stay in sync:

```typescript
// server/db/schema.ts
import type { InferSelectModel, InferInsertModel } from 'drizzle-orm'

export type Submission    = InferSelectModel<typeof submissions>
export type NewSubmission = InferInsertModel<typeof submissions>
```

```typescript
// server/utils/email.ts
import type { Submission } from '../db/schema'

export async function sendNotification(sub: Submission): Promise<void> {
  // sub.id, sub.name, etc. all typed from the schema
}
```

`InferSelectModel` is the row as you'd read it (all columns present, defaults filled). `InferInsertModel` is the row as you'd write it (optional fields are optional, defaults are optional, generated columns are absent).

## D1-specific concerns

- **No transactions across requests.** D1 supports transactions within a single query batch (`db.batch([...])`); don't try to span multiple HTTP requests.
- **Row size**: 2 MB at most. Don't store images or large JSON blobs.
- **No `FOR UPDATE` / row locking.** D1 is eventual-consistency under the hood; use IDs and last-write-wins for concurrent updates.
- **No stored procedures.** Logic stays in TypeScript.
- **`now()` doesn't exist in SQLite** — use `datetime('now')` (UTC) or `strftime('%s', 'now')` for unix timestamps.

## Anti-patterns

- ❌ String SQL for normal queries — `db.run("SELECT * FROM submissions WHERE id = '" + id + "'")` is both unsafe and untyped
- ❌ Reaching into raw `db.session` / `db.dialect` — Drizzle's surface is the query builder; everything else is internals
- ❌ Defining multiple `sqliteTable` calls for the same table name in different files — must be unique per schema export
- ❌ Storing booleans as `text('active')` with `'true'/'false'` strings — use `integer('active', { mode: 'boolean' })` instead