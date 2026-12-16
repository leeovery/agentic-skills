<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Tests\Concerns\Tables;

/**
 * Every table and partitioned table in the schema. A partition is reached through its parent, and the role is
 * granted only the parent.
 *
 * @return list<object{name: string, enabled: bool, forced: bool, has_policy: bool}>
 */
function tablesInSchema(): array
{
    return DB::select(<<<'SQL'
        SELECT relname AS name, relrowsecurity AS enabled, relforcerowsecurity AS forced,
            EXISTS (SELECT 1 FROM pg_policy WHERE polrelid = pg_class.oid) AS has_policy
        FROM pg_class
        WHERE relnamespace = current_schema()::regnamespace AND relkind IN ('r', 'p') AND NOT relispartition
        ORDER BY relname
    SQL);
}

test('will force row-level security, with a policy, on every table not named central', function (): void {
    $unprotected = collect(tablesInSchema())
        ->reject(fn (object $table): bool => in_array($table->name, Tables::CENTRAL, true))
        ->reject(fn (object $table): bool => $table->enabled && $table->forced && $table->has_policy)
        ->pluck('name')
        ->all();

    expect($unprotected)->toBe([]);
});

test('will name only tables that exist as central', function (): void {
    expect(array_diff(Tables::CENTRAL, collect(tablesInSchema())->pluck('name')->all()))->toBe([]);
});
