# Sorting Conventions

## Core Rule (MANDATORY)

**Never sort on `created_at` or `updated_at`. Always sort on the auto-increment primary key `id`. If the table has no auto-increment `id`, STOP and ask the user which column to sort on.**

No table may be ordered by `created_at`. Not "as a tiebreaker", not "just for this one listing", not "because these rows are days apart anyway".

## Why

`created_at` has one-second granularity. Every row written inside a single request or transaction shares the same timestamp, so ordering on it leaves ties that SQL resolves arbitrarily — the same query can return a different order on different runs, and paginated lists can repeat or drop rows between pages.

A real example from this project: a stock ledger wrote raw-material consumption first and the product stock-in second, correctly. The movements list ordered by `created_at` only, all four rows shared the same second, and MySQL returned the tie in ascending id — so a newest-first table displayed the oldest row of the batch on top and the ledger read backwards.

`id` is unique, monotonic, and is the true insert order. It never ties.

## Forbidden vs Correct

| ❌ Never | ✅ Always |
|---------|----------|
| `->latest()` (defaults to `created_at`) | `->latest('id')` |
| `->oldest()` | `->oldest('id')` |
| `->latest('created_at')` | `->latest('id')` |
| `->orderBy('created_at')` | `->orderBy('id')` |
| `->orderByDesc('created_at')` | `->orderByDesc('id')` |
| `->orderBy('updated_at', 'desc')` | `->orderByDesc('id')` |
| `ORDER BY created_at` in raw SQL / `DB::raw` | `ORDER BY id` |
| client-side sort on a date string (TSX/Blade) | order from the backend by `id` |

`->latest()` with no argument is `->latest('created_at')`. It is a violation. Write `->latest('id')` explicitly — never rely on the default.

```php
// ✅ Correct
Model::latest('id')->paginate(15);
Model::query()->orderByDesc('id')->get();

// ❌ Wrong
Model::latest()->paginate(15);
Model::query()->orderBy('created_at', 'desc')->get();
```

## Composite Sorts — `id` Is Always the Final Tiebreaker

Any sort on a non-unique column must end with `id` so the result is deterministic:

```php
// ✅ Correct
->orderBy('sort_order')->latest('id')
->orderBy('status')->orderByDesc('id')

// ❌ Wrong — ties are resolved arbitrarily
->orderBy('sort_order')
->orderBy('status')->orderByDesc('created_at')
```

## No Auto-Increment `id` — ASK, Never Guess

When the table has no auto-increment `id` — pivot tables without a key, UUID/ULID primary keys, `groupBy` aggregates, `union` queries, external API collections — **STOP and ask the user which column to sort on.**

Do not pick a column yourself. Do not fall back to `created_at`. Do not leave the query unordered and hope for the best.

## Filtering on `created_at` Is Still Fine

The ban is on `ORDER BY` only. These remain correct:

```php
->whereDate('created_at', '>=', $from)
->whereBetween('created_at', [$from, $to])
->where('created_at', '<', now()->subDays(30))
```

Display of `created_at` is governed separately by `date-formatting-conventions` — always send `created_date` / `created_date_time`, never raw `created_at`.

## Checklist

- [ ] No `->latest()` / `->oldest()` without an explicit `'id'`
- [ ] No `orderBy` / `orderByDesc` on `created_at` or `updated_at` anywhere
- [ ] Every non-unique sort ends with an `id` tiebreaker
- [ ] Tables with no auto-increment `id` were raised with the user, not guessed
