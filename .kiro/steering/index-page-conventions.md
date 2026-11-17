---
inclusion: always
---

# Index/List Page Conventions

## Pattern

All index (list) pages follow this structure using table components:

```tsx
import { Head, usePage } from '@inertiajs/react';
import { Eye } from 'lucide-react';
import Pagination from '@/components/table/pagination';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import TextLink from '@/components/ui/button/text-link';
import ButtonCreate from '@/components/ui/button/button-create';
import AppLayout from '@/layouts/admin/app-layout';
import { type BreadcrumbItem, type SharedData } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Blogs', href: '/dashboard' },
];

interface ItemData {
    id: number;
    title: string;
    is_active: number;
    display_img: string;
}

interface PageProps extends SharedData {
    data: {
        data: ItemData[];
        [key: string]: unknown;
    };
}

export default function Index() {
    const data = usePage<PageProps>().props.data;
    const items = data?.data || [];

    const thead = [
        { title: 'Title', className: 'p-3' },
        { title: 'Image', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'View', className: 'p-3' },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Blogs" />
            <ButtonCreate href={route('admin.blog.create')} text="Add New" />

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        {items.map((item: ItemData) => (
                            <tr key={item.id} className="border-t border-gray-200">
                                <td className="p-3">{item.title}</td>
                                <td className="p-3">
                                    <img src={item.display_img} alt="" width={48} />
                                </td>
                                <td className="p-3">{item.is_active == 1 ? 'active' : 'inactive'}</td>
                                <td className="p-3">
                                    <TextLink href={route('admin.blog.show', item.id)}>
                                        <Eye className="h-4 w-4" />
                                    </TextLink>
                                </td>
                            </tr>
                        ))}
                    </TBody>
                </Table>
                <Pagination data={data} />
            </TableCard>
        </AppLayout>
    );
}
```

## Components Used

| Component | Purpose |
|-----------|---------|
| `<TableCard>` | Wrapper card for the table |
| `<Table>` | The `<table>` element |
| `<THead data={thead} />` | Table header from array of `{ title, className }` |
| `<TBody>` | Table body wrapper |
| `<Pagination data={data} />` | Pagination controls (pass the full paginated response) |
| `<ButtonCreate href={...} text="..." />` | "Add New" button at the top |
| `<TextLink href={...}>` | Action link (wrap icons inside) |

## Rules

1. **Always** use `<TableCard>`, `<Table>`, `<THead>`, `<TBody>`, `<Pagination>` for list pages
2. **Always** use `<ButtonCreate>` for the "Add New" action
3. **Always** use `<TextLink>` with icons for row actions (view, edit, delete)
4. **Always** define a typed interface for the page props
5. **Always** access data via `usePage<PageProps>().props.data`
6. **Always** extract items with `data?.data || []`
7. **Always** use `key={item.id}` on table rows
8. **Always** use `item.created_date`, `item.created_time`, or `item.created_date_time` for displaying dates/times in tables — never use raw `created_at`. Models must extend `App\Models\Model` (or a base model that extends it).
9. Display status as: `item.is_active == 1 ? 'active' : 'inactive'`
10. Display images with: `<img src={item.display_img} alt="" width={48} />`
