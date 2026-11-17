---
inclusion: always
---

# Pagination Conventions

## Pagination Types

| Type | Behavior | Supported In |
|------|----------|--------------|
| `classic` | Standard numbered page links | TSX + Blade |
| `infinite` | Auto-loads next page on scroll | TSX only |
| `load_more` | Button click loads next page | TSX only |

## Configuration

Pagination type per page is controlled in `config/versionSwitcher.php`, organized as **role > feature**:

```php
'pagination' => [
    'user' => [
        'blog' => 'infinite',      // classic, infinite, load_more
        'service' => 'infinite',
        'product' => 'infinite',
    ],
    'admin' => [
        'blog' => 'classic',
        'service' => 'classic',
        'product' => 'classic',
    ],
],
```

## Backend Pattern

### Controller — Use `$this->paginateOrRender()`

The base Controller provides `paginateOrRender()` which automatically returns JSON for AJAX requests (TSX infinite/load_more) or renders the full page (Blade/Inertia first load):

```php
public function index(Request $request)
{
    $data = Model::whereIsActive(1)->with('media')->latest('id')->paginate(12)->withQueryString();

    $paginationType = config('versionSwitcher.pagination.role.feature', 'infinite');

    $this->seo(title: 'Page Title');

    return $this->paginateOrRender('feature/role/index', compact('data', 'paginationType'));
}
```

**That's it.** No manual JSON guard needed. The `paginateOrRender` method handles:
- Normal browser request → renders full page (Blade or Inertia)
- AJAX JSON request (from infinite scroll) → returns `response()->json($data['data'])`

### Rules

1. **Always** use `->paginate()` with `->withQueryString()`
2. **Always** use `$this->paginateOrRender()` instead of `$this->render()` on paginated pages
3. **Always** pass `paginationType` from config as a prop
4. The `paginationKey` parameter defaults to `'data'` — override if your paginator prop has a different name (e.g. `'warehouses'`):
   ```php
   return $this->paginateOrRender('stock/admin/warehouse/index', compact('warehouses', 'filters'), 'warehouses');
   ```

---

## TSX Frontend — PaginationWrapper Component

Use the `PaginationWrapper` component from `@/components/pagination`:

```tsx
import PaginationWrapper from '@/components/pagination';
import { type Paginator } from '@/components/pagination/types';

interface PageProps {
    data: Paginator<ItemData>;
    paginationType?: 'classic' | 'infinite' | 'load_more';
}

export default function Index() {
    const { data, paginationType = 'infinite' } = usePage().props as unknown as PageProps;

    return (
        <PaginationWrapper data={data} type={paginationType} route={route('feature.role.index')}>
            {(items) => (
                <div className="grid gap-6 md:grid-cols-3">
                    {items.map((item) => <Card key={item.id} item={item} />)}
                </div>
            )}
        </PaginationWrapper>
    );
}
```

### Props

| Prop | Type | Required | Description |
|------|------|----------|-------------|
| `data` | `Paginator<T>` | Yes | Laravel paginator response |
| `type` | `'classic' \| 'infinite' \| 'load_more'` | No (default: `'classic'`) | Pagination behavior |
| `route` | `string` | For infinite/load_more | URL for fetching next pages |
| `filters` | `Record<string, string \| number \| undefined>` | No | Active filters to pass on each fetch |
| `children` | `(items: T[]) => ReactNode` | For infinite/load_more | Render prop for items |
| `buttonLabel` | `string` | No | Custom "Load More" button text |

### Behavior by Type

- **`classic`** — renders `children(data.data)` + numbered page links below. No AJAX.
- **`infinite`** — renders items, auto-fetches next page when user scrolls to bottom.
- **`load_more`** — renders items + "Load More" button. Fetches next page on click.

### Rules (TSX)

1. **Always** import from `@/components/pagination` (not `@/components/table/pagination` for paginated grids/cards)
2. **Always** use `route()` helper for the route prop — never hardcode URLs
3. **Always** type the data prop as `Paginator<YourItemType>`
4. **Always** pass `paginationType` from page props (from controller) — don't hardcode the type
5. For **admin table pages** — continue using `<Pagination data={data} />` from `@/components/table/pagination` (classic only, inside `<TableCard>`)
6. For **user-facing card/grid/list pages** — use `<PaginationWrapper>` with the configurable type

---

## Blade Frontend — Classic Only

Blade always uses classic pagination regardless of the `paginationType` config value. Wrap content with `<x-pagination.wrapper>`:

```blade
<x-pagination.wrapper :data="$data" :type="$paginationType" route="blog.index">
    <div class="grid gap-6 md:grid-cols-3">
        @foreach ($data as $item)
            {{-- card markup --}}
        @endforeach
    </div>
</x-pagination.wrapper>
```

The Blade wrapper renders `{{ $slot }}` + classic page links (`$data->links()`). The `type` and `route` props are accepted but ignored in Blade mode (they exist for API parity with TSX).

---

## File Locations

### TSX Components (`resources/js/components/pagination/`)

| File | Purpose |
|------|---------|
| `index.tsx` | `PaginationWrapper` — main export, switches by type |
| `types.ts` | `Paginator<T>` interface |
| `use-infinite-scroll.ts` | Hook: IntersectionObserver + fetch + dedup |
| `classic-pagination.tsx` | Numbered page links |
| `infinite-pagination.tsx` | Auto-scroll loading |
| `load-more-pagination.tsx` | Button-triggered loading |

### Blade Components (`resources/views/components/pagination/`)

| File | Purpose |
|------|---------|
| `wrapper.blade.php` | `<x-pagination.wrapper>` — renders slot + classic links |
| `classic.blade.php` | `$data->links()` |

---

## Admin Table Pages — No Change

Admin index pages that use `<TableCard>` + `<Table>` continue using the existing pattern:

```tsx
import Pagination from '@/components/table/pagination';

<TableCard>
    <Table>...</Table>
    <Pagination data={data} />
</TableCard>
```

No `PaginationWrapper` needed — admin tables always use classic.

---

## Reference Implementations

- **TSX**: `resources/js/pages/blog/user/index/v1.tsx` (PaginationWrapper with configurable type)
- **Blade**: `resources/views/features/blog/user/index/v1.blade.php` (classic via wrapper)
- **Controller**: `Blog/User/BlogController@index` (paginateOrRender)
- **Ecom infinite scroll**: `Stock/Admin/WarehouseController@index`, `Finance/Admin/ChequeController@index`
