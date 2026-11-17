# Export Conventions

## Library

All exports use **Maatwebsite/Laravel-Excel** (`maatwebsite/excel`).

## Directory Structure

```
src/Exports/{Feature}/{Role}/{ExportName}Export.php
```

Namespace: `App\Exports\{Feature}\{Role}`

Examples:
- `App\Exports\Ecommerce\Admin\OrdersExport`
- `App\Exports\Stock\Admin\SerialNumbersExport`
- `App\Exports\Auth\Admin\UsersExport`

## Export Class Pattern

```php
<?php

namespace App\Exports\Feature\Admin;

use App\Models\Feature\Resource;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ResourcesExport implements FromGenerator, WithHeadings, WithMapping
{
    public function __construct(private readonly \Generator $cursor) {}

    public function generator(): \Generator
    {
        return $this->cursor;
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'ID',
            'Title',
            'Status',
            'Created At',
        ];
    }

    /**
     * @param  Resource  $row
     * @return array<int, mixed>
     */
    public function map($row): array
    {
        return [
            $row->id,
            $row->title,
            $row->is_active ? 'Active' : 'Inactive',
            $row->created_at->format('Y-m-d H:i'),
        ];
    }
}
```

## Export Trigger Pattern — Queued via ExportQueueController

Exports are NOT triggered via `window.open()` for large datasets. Instead, they use a **queued export** pattern:

1. Frontend sends a POST request to `ExportQueueController::queue()`
2. Controller creates an `ExportRequest` record and dispatches `ExportMailJob`
3. Job generates the file and emails it to the admin

### Controller (centralized in `Common/Admin/ExportQueueController`)

```php
public function queue(Request $request): JsonResponse
{
    $validated = $request->validate([
        'export_type' => ['required', 'string'],
        'format' => ['required', 'in:pdf,excel'],
        'date_from' => ['nullable', 'date_format:Y-m-d'],
        'date_to' => ['nullable', 'date_format:Y-m-d'],
    ]);

    $admin = auth('admin')->user();
    $map = $this->getExportMap();

    // ... resolve export class and cursor, dispatch job
    ExportMailJob::dispatch($exportRequest);

    return response()->json(['message' => 'Export queued. You will receive an email.']);
}
```

### Frontend — Trigger Export

```tsx
function handleExport() {
    router.post(route('admin.export.queue'), {
        export_type: 'orders',
        format: 'excel',
        date_from: dateFrom,
        date_to: dateTo,
    });
}
```

## Small/Direct Downloads (simple, small datasets)

For small exports that can be returned immediately (no queue):

### Controller

```php
public function export(Request $request)
{
    $query = Model::query();

    if ($request->date_from) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }

    return Excel::download(
        new ResourcesExport($query->cursor()),
        'resources-export.xlsx'
    );
}
```

### Route (GET)

```php
Route::get('{feature}/export', [Controller::class, 'export'])->name('{feature}.export');
```

### Frontend

```tsx
function handleExport() {
    const params = new URLSearchParams();
    params.append('date_from', dateFrom);
    params.append('date_to', dateTo);
    window.open(route('admin.feature.export') + '?' + params.toString(), '_blank');
}
```

**Never use `useFormHandler` or `router.post()` for direct file downloads** — Inertia cannot handle binary responses.

## Publish Class Integration

Add exports to the feature's `paths()`:

```php
$this->src('/Exports/{Feature}') => app_path('Exports/{Feature}'),
```

## Rules

1. **Always** use Maatwebsite/Laravel-Excel — never raw CSV generation
2. **Always** organize exports by feature and role: `Exports/{Feature}/{Role}/`
3. **Always** implement `FromGenerator` with cursor for large datasets — never `FromCollection` (memory)
4. **Always** use queued exports (ExportMailJob) for large/complex exports
5. **Only** use direct `GET` downloads for small, simple exports
6. **Never** use `useFormHandler` or `router.post()` for file downloads on the frontend
7. **Always** add `$this->src('/Exports/{Feature}')` to the Publish class paths
