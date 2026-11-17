# Reorder / Sort Order Conventions

## Overview

The reorder system allows admins to drag-and-drop items in admin index tables to change their display order. The order is stored in a `sort_order` integer column. Items are displayed with `orderBy('sort_order')->latest('id')` — same sort_order values are broken by newest ID first.

## Database

Add `sort_order` to the feature's existing `create_*_table` migration (do NOT create a separate migration):

```php
$table->integer('sort_order')->default(0);
$table->boolean('is_active')->default(1);  // sort_order goes just before is_active
```

## Model

Add `sort_order` to the model's `$casts`:

```php
protected $casts = [
    'sort_order' => 'integer',
];
```

## Controller — Admin

### Index query

```php
Model::orderBy('sort_order')->latest('id')->paginate(15)->through(fn ($item) => [
    // ... include 'sort_order' => $item->sort_order in the output
]);
```

### Store method — save sort_order

```php
$data->sort_order = $request->sort_order ?? 0;
```

### Update method — save sort_order

```php
$data->sort_order = $request->sort_order ?? $data->sort_order;
```

### Reorder method (add before `uniqueSlug`)

```php
public function reorder(Request $request): RedirectResponse|JsonResponse
{
    $request->validate([
        'ids' => 'required|array',
        'ids.*' => 'integer|exists:{table},id',
    ]);

    foreach ($request->ids as $position => $id) {
        Model::where('id', $id)->update(['sort_order' => $position]);
    }

    return $this->respond('back', 'Order updated successfully');
}
```

Requires `use Illuminate\Http\Request;` import.

## Controller — User (frontend-facing)

Update the query ordering:

```php
Model::whereIsActive(1)->orderBy('sort_order')->latest('id')->paginate(12)
```

## Routes

Add to both `routes/{feature}/admin.php` and `routes/{feature}/admin_api.php`:

```php
Route::post('/{feature}/reorder', [Controller::class, 'reorder'])->name('{feature}.reorder');
```

Place it AFTER `Route::resource(...)` — since it's a POST to a specific path, it won't conflict with the resource routes.

## Factory

Add `'sort_order' => 0` to the factory definition.

## TSX — Admin Index Page (drag-and-drop)

Use the shared components:

```tsx
import SortableRow from '@/components/table/sortable-row';
import SortableTableWrapper from '@/components/table/sortable-table-wrapper';

// In the component:
<SortableTableWrapper items={items} reorderUrl={route('admin.{feature}.reorder')}>
    {(sortedItems) => (
        <TableCard>
            <Table>
                <THead data={thead} />  {/* First column: { title: '', className: 'w-10 p-3' } */}
                <TBody>
                    {sortedItems.map((item) => (
                        <SortableRow key={item.id} id={item.id}>
                            <td className="p-3">{item.title}</td>
                            {/* ... other columns */}
                        </SortableRow>
                    ))}
                </TBody>
            </Table>
            <Pagination data={data} />
        </TableCard>
    )}
</SortableTableWrapper>
```

### Key points:
- `SortableTableWrapper` accepts `items` (the page data array) and `reorderUrl`
- It renders a "Save Order" button when changes are detected
- `SortableRow` renders a drag handle in the first `<td>` automatically
- The `thead` array needs an empty first column: `{ title: '', className: 'w-10 p-3' }`

## TSX — Create/Edit Forms

Add a sort_order number input before the is_active switch:

```tsx
<InputDiv type="number" label="Sort Order" name="sort_order" inputDivData={inputDivData} />
<InputDiv type="switch" label="Active" name="is_active" inputDivData={inputDivData} />
```

Add `sort_order: number` to `FormType` and set initial value to `0` (create) or `item.sort_order ?? 0` (edit).

## Blade — Admin Index Page (drag-and-drop)

Use `<x-table.element.sortable-wrapper>` component:

```blade
@vite(['resources/js/sortable-table.js'])  {{-- In the head slot --}}

<x-table.element.sortable-wrapper :reorderUrl="route('admin.{feature}.reorder')">
    <x-table.type.responsive title="..." :addUrl="route('admin.{feature}.create')">
        <x-table.element.thead>
            <x-table.element.tr>
                <x-table.element.th data="" />  {{-- Empty column for drag handle --}}
                {{-- ... other columns --}}
            </x-table.element.tr>
        </x-table.element.thead>

        <tbody data-sortable-body>
            @forelse ($data as $i)
                <tr data-id="{{ $i['id'] }}" class="border-t border-border transition-colors hover:bg-muted/40">
                    <td class="p-3">
                        <span data-sort-handle class="cursor-grab text-muted-foreground hover:text-foreground active:cursor-grabbing">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="12" r="1"/><circle cx="9" cy="5" r="1"/><circle cx="9" cy="19" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="15" cy="5" r="1"/><circle cx="15" cy="19" r="1"/></svg>
                        </span>
                    </td>
                    {{-- ... other columns using raw <td> --}}
                </tr>
            @empty
                ...
            @endforelse
        </tbody>
    </x-table.type.responsive>
</x-table.element.sortable-wrapper>
```

### Key points:
- Include `@vite(['resources/js/sortable-table.js'])` in the `<head>` slot
- Use raw `<tbody data-sortable-body>` and `<tr data-id="...">` (NOT `<x-table.element.tbody>` / `<x-table.element.tr>`) — SortableJS needs direct access to DOM attributes
- The `data-sort-handle` span is the drag grip icon
- The `<x-table.element.sortable-wrapper>` wraps the entire `<x-table.type.responsive>`

## Blade — Create/Edit Forms

```blade
<x-form.element.input1 name="sort_order" label="Sort Order" type="number" :value="0" div="2" />
<x-form.element.input1 name="is_active" label="Status" type="switch" :value="1" />
```

For edit: `:value="$data['sort_order'] ?? 0"`

## NPM Dependencies

- TSX: `@dnd-kit/core`, `@dnd-kit/sortable`, `@dnd-kit/utilities` (React drag-and-drop)
- Blade: `sortablejs` (vanilla JS, exposed as `window.Sortable` via `resources/js/sortable-table.js`)

## Ordering Logic

```php
->orderBy('sort_order')->latest('id')
```

- Lower `sort_order` = appears first
- Same `sort_order` = newest ID first (default 0 means all new items appear at top, ordered by creation)
- Drag-and-drop reorders within the current page only (paginated)
- The sort_order number field in create/edit allows manual positioning across pages

## Files Involved (per feature)

| Artifact | Location |
|----------|----------|
| Migration | `database/migrations/{Feature}/create_{table}_table.php` |
| Model | `src/Models/{Feature}/{Model}.php` |
| Admin Controller | `src/Http/Controllers/{Feature}/Admin/{Feature}Controller.php` |
| User Controller | `src/Http/Controllers/{Feature}/User/{Feature}Controller.php` |
| Web Route | `routes/{feature}/admin.php` |
| API Route | `routes/{feature}/admin_api.php` |
| Factory | `database/factories/{Feature}/{Model}Factory.php` |
| TSX Index | `resources/js/pages/{feature}/admin/index.tsx` |
| TSX Create | `resources/js/pages/{feature}/admin/create.tsx` |
| TSX Edit | `resources/js/pages/{feature}/admin/edit.tsx` |
| Blade Index | `resources/views/features/{feature}/admin/index.blade.php` |
| Blade Create | `resources/views/features/{feature}/admin/create.blade.php` |
| Blade Edit | `resources/views/features/{feature}/admin/edit.blade.php` |

## Shared Components (do NOT recreate)

| Component | Path |
|-----------|------|
| TSX SortableRow | `resources/js/components/table/sortable-row.tsx` |
| TSX SortableTableWrapper | `resources/js/components/table/sortable-table-wrapper.tsx` |
| Blade sortable-wrapper | `resources/views/components/table/element/sortable-wrapper.blade.php` |
| JS SortableJS loader | `resources/js/sortable-table.js` |
