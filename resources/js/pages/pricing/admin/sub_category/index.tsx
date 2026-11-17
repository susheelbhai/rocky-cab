import { Head, usePage } from '@inertiajs/react';
import { Eye } from 'lucide-react';
import Pagination from '@/components/table/pagination';
import SortableRow from '@/components/table/sortable-row';
import SortableTableWrapper from '@/components/table/sortable-table-wrapper';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import TextLink from '@/components/ui/button/text-link';
import ButtonCreate from '@/components/ui/button/button-create';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';

interface SubCategoryRow {
    id: number;
    title: string;
    slug: string;
    category: string | null;
    plans_count: number;
    is_default: number;
    is_active: number;
    sort_order: number;
}

interface PageProps extends SharedData {
    data: {
        data: SubCategoryRow[];
        [key: string]: unknown;
    };
}

export default function Index() {
    const data = usePage<PageProps>().props.data;
    const items = data?.data || [];

    const thead = [
        { title: '', className: 'w-10 p-3' },
        { title: 'Title', className: 'p-3' },
        { title: 'Category', className: 'p-3' },
        { title: 'Plans', className: 'p-3' },
        { title: 'Default', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'View', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="Pricing Sub-Categories" />

            <ButtonCreate href={route('admin.pricing-sub-category.create')} text="Add New" />

            <SortableTableWrapper items={items} reorderUrl={route('admin.pricing-sub-category.reorder')}>
                {(sortedItems) => (
                    <TableCard>
                        <Table>
                            <THead data={thead} />
                            <TBody>
                                {sortedItems.map((item) => (
                                    <SortableRow key={item.id} id={item.id}>
                                        <td className="p-3">{item.title}</td>
                                        <td className="p-3">{item.category}</td>
                                        <td className="p-3">{item.plans_count}</td>
                                        <td className="p-3">{item.is_default == 1 ? 'yes' : '—'}</td>
                                        <td className="p-3">{item.is_active == 1 ? 'active' : 'inactive'}</td>
                                        <td className="p-3">
                                            <TextLink href={route('admin.pricing-sub-category.show', item.id)}>
                                                <Eye className="h-4 w-4" />
                                            </TextLink>
                                        </td>
                                    </SortableRow>
                                ))}
                            </TBody>
                        </Table>
                        <Pagination data={data} />
                    </TableCard>
                )}
            </SortableTableWrapper>
        </AppLayout>
    );
}
