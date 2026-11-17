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

interface CategoryRow {
    id: number;
    title: string;
    slug: string;
    sub_categories_count: number;
    is_active: number;
    sort_order: number;
}

interface PageProps extends SharedData {
    data: {
        data: CategoryRow[];
        [key: string]: unknown;
    };
}

export default function Index() {
    const data = usePage<PageProps>().props.data;
    const items = data?.data || [];

    const thead = [
        { title: '', className: 'w-10 p-3' },
        { title: 'Title', className: 'p-3' },
        { title: 'Slug', className: 'p-3' },
        { title: 'Sub-Categories', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'View', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="Pricing Categories" />

            <ButtonCreate href={route('admin.pricing-category.create')} text="Add New" />

            <SortableTableWrapper items={items} reorderUrl={route('admin.pricing-category.reorder')}>
                {(sortedItems) => (
                    <TableCard>
                        <Table>
                            <THead data={thead} />
                            <TBody>
                                {sortedItems.map((item) => (
                                    <SortableRow key={item.id} id={item.id}>
                                        <td className="p-3">{item.title}</td>
                                        <td className="p-3">{item.slug}</td>
                                        <td className="p-3">{item.sub_categories_count}</td>
                                        <td className="p-3">{item.is_active == 1 ? 'active' : 'inactive'}</td>
                                        <td className="p-3">
                                            <TextLink href={route('admin.pricing-category.show', item.id)}>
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
