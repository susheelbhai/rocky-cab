# Page Conventions

## Directory Structure

Frontend page components are organized by **feature first**, with **role as a subdirectory**:

```
resources/js/pages/{feature}/{role}/
```

## Render Path Format

Controllers use the render path format: `{feature}/{role}/{action}`

Example: `$this->render('blog/admin/index', $data)`

This maps to:
- **Inertia**: `resources/js/pages/blog/admin/index.tsx`
- **Blade**: `resources/views/features/blog/admin/index.blade.php` (dot-notation: `blog.admin.index`)

## Features

| Feature | Roles | Pages |
|---------|-------|-------|
| auth | admin, user, partner | login, register, forgot-password, etc. |
| blog | admin, user | index, create, edit, show |
| webpages | admin, user | edit_pages, faq, gallery, etc. |
| product | admin, user | index, create, edit, show, product_category, product_enquiry |
| service | admin, user | index, create, edit, show |
| dashboard | admin, user, partner | index.tsx, settings (appearance, password, profile) |
| common | admin, partner | forms, admin CRUD, notifications |

## Import Paths

- Use `@/` alias for imports from shared code (components, hooks, layouts, lib, types)
- Relative imports (`../`) only for files within the same feature subtree

## Show Page Pattern

Show pages display a single resource. The controller fetches with `findOrFail()` and passes it to the page.

### Controller

```php
public function show($id)
{
    $data = Model::findOrFail($id);
    $data->load(['items', 'payments']);  // eager-load relationships if needed

    $this->seo(title: "{$data->title} — Admin");

    return $this->render('feature/role/show', compact('data'));
}
```

For show pages with cross-feature sections, pass feature flags:

```php
return $this->render('feature/role/show', [
    'order' => $order,
    'features' => [
        'warranty' => config('features.warranty', false),
        'stock' => config('features.stock', false),
    ],
]);
```

### Page Structure

Show pages use section components (see `component-conventions.md`):

```
pages/{feature}/{role}/{resource}/
├── show.tsx                  ← thin orchestrator
└── components/
    ├── types.ts              ← types + helpers
    ├── DetailsTable.tsx      ← key-value detail view
    └── ItemsTable.tsx        ← related items list
```

### show.tsx

```tsx
import { Head, usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/admin/app-layout';
import { type BreadcrumbItem, type SharedData } from '@/types';
import { type Resource } from './components/types';
import DetailsTable from './components/DetailsTable';
import ItemsTable from './components/ItemsTable';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Resources', href: '/admin/resource' },
    { title: 'Detail', href: '#' },
];

export default function Show() {
    const { data } = usePage<SharedData>().props as any as { data: Resource };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={data.title} />
            <DetailsTable data={data} />
            <ItemsTable items={data.items} />
        </AppLayout>
    );
}
```

### Accessing Props

```tsx
// Single resource passed as `data`
const { data } = usePage<SharedData>().props as any as { data: Resource };

// Named props (e.g. order + features)
const { order, features } = usePage<SharedData>().props as any as { order: Order; features: Features };
```

### Detail Table Section (key-value view)

```tsx
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import { type Resource } from './types';

export default function DetailsTable({ data }: { data: Resource }) {
    return (
        <TableCard>
            <Table>
                <TBody>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Title</td>
                        <td className="p-3">{data.title}</td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Status</td>
                        <td className="p-3">{data.is_active === 1 ? 'Active' : 'Inactive'}</td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Created</td>
                        <td className="p-3">{data.created_date}</td>
                    </tr>
                </TBody>
            </Table>
        </TableCard>
    );
}
```

### Action Buttons on Show Pages

Use the `Button` component for confirmed actions (see `ui-conventions.md`):

```tsx
<Button
    method="post"
    href={route('admin.resource.approve', data.id)}
    text="Approve"
    style="success"
    confirmTitle="Approve this resource?"
    confirmText="This action cannot be undone."
    confirmButtonText="Yes, approve"
/>
```

## Rules

- New pages must follow the `{feature}/{role}/{action}` pattern
- Shared components stay in `resources/js/components/`
- Layouts stay in `resources/js/layouts/{role}/`
- Public user pages (home, about, blog, products) use `@/layouts/user/app-layout` (`guest_default` header). Authenticated user app pages (dashboard, profile, 2FA) use `@/layouts/user/app-sidebar-layout` (`user_default` sidebar). Blade twins: `<x-layout.user.app>` vs `<x-layout.user.app-sidebar>`.
- Show pages must use section components — no inline tables in the page file
- Always define types in `components/types.ts`
- Always use `data.created_date` or `data.created_date_time` for dates — never raw `created_at` (use `_date_time` when time matters)
- Feature-conditional sections check feature props: `{features.warranty && <Section />}`
