# Date & Time Formatting Conventions

## Core Rule

**All dates, times, and datetimes MUST be formatted on the backend before sending to the frontend.** The frontend NEVER formats, parses, or manipulates date/time values. It only displays the pre-formatted string it receives.

## How to Format

### Option 1: Model Attributes (Preferred for Model Data)

Models that extend `App\Models\Model` inherit `HasFormattedDates`, which provides:

| Attribute | Format | Example |
|-----------|--------|---------|
| `$model->created_date` | `jS F Y` | 23rd July 2026 |
| `$model->created_time` | `h:i A` | 12:02 AM |
| `$model->created_date_time` | `jS F Y, h:i A` | 23rd July 2026, 12:02 AM |
| `$model->updated_date` | `jS F Y` | 23rd July 2026 |
| `$model->updated_date_time` | `jS F Y, h:i A` | 23rd July 2026, 12:02 AM |

Use these attributes in controllers when passing model data to the frontend:

```php
// ✅ Correct — use model attribute
'created_date' => $model->created_date,
'created_date_time' => $model->created_date_time,

// ❌ Wrong — manual format in controller
'created_at' => $model->created_at->format('M d, Y H:i'),
'created_at' => $model->created_at->format('Y-m-d'),
```

### Option 2: Helper Methods (For Non-Model Dates)

For dates that don't come from a model attribute (e.g., pivot timestamps, computed dates, raw query results), use `App\Helpers\Helper`:

| Method | Format | Example |
|--------|--------|---------|
| `Helper::customDate($dateString)` | `jS F Y` | 23rd July 2026 |
| `Helper::customTime($dateString)` | `h:i A` | 12:02 AM |
| `Helper::customDateTime($dateString)` | `jS F Y, h:i A` | 23rd July 2026, 12:02 AM |

```php
use App\Helpers\Helper;

// ✅ Correct — use Helper for non-model dates
'approved_at' => $data->approved_at ? Helper::customDateTime($data->approved_at) : null,
'expired_date' => Helper::customDate($expiryDate),

// ❌ Wrong — manual format
'approved_at' => $data->approved_at?->format('M d, Y H:i'),
```

## What Is Forbidden

### Backend (Controllers, Services)

```php
// ❌ NEVER use ->format() to send dates to the frontend
'date' => $model->created_at->format('Y-m-d'),
'date' => $model->some_date?->format('M d, Y H:i'),
'date' => Carbon::now()->format('d/m/Y'),

// ❌ NEVER send raw Carbon/DateTime objects
'date' => $model->created_at,
'date' => now(),
```

### Frontend (React/TSX)

```tsx
// ❌ NEVER format dates in frontend code
new Date(item.created_at).toLocaleDateString()
dayjs(item.date).format('DD MMM YYYY')
moment(item.date).format('YYYY-MM-DD')
item.created_at.split('T')[0]
new Intl.DateTimeFormat('en', {...}).format(new Date(item.date))

// ✅ CORRECT — just display the pre-formatted string
<td>{item.created_date}</td>
<td>{item.created_date_time}</td>
<span>{data.approved_at}</span>
```

## When Raw `created_at` / `updated_at` Is Acceptable

- **Filtering**: `->whereDate('created_at', '>=', $date)`, `->whereBetween('created_at', [...])` — this is fine
- **Sorting**: NEVER. `->orderBy('created_at')` and bare `->latest()` are forbidden — sort on `id` (`->latest('id')`), see `sorting-conventions`
- **Internal PHP logic**: comparing dates, calculating durations — fine
- **Sending to frontend for display**: NEVER

## Summary

1. For model timestamps → use `$model->created_date`, `$model->created_date_time`, etc.
2. For other dates → use `Helper::customDate()`, `Helper::customDateTime()`, `Helper::customTime()`
3. Frontend receives a formatted string and displays it as-is — no parsing, no formatting
4. Never use `->format()` in controller render data
5. Never use JavaScript date libraries (dayjs, moment, Intl) for formatting display dates
