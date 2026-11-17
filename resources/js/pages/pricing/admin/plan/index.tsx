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

interface PlanRow {
    id: number;
    title: string;
    sub_category: string | null;
    price: string;
    old_price: string | null;
    price_suffix: string | null;
    is_popular: number;
    features_count: number;
    is_active: number;
    sort_order: number;
}

interface PageProps extends SharedData {
    data: {
        data: PlanRow[];
        [key: string]: unknown;
    };
}

export default function Index() {
    const data = usePage<PageProps>().props.data;
    const items = data?.data || [];

    const thead = [
        { title: '', className: 'w-10 p-3' },
        { title: 'Title', className: 'p-3' },
        { title: 'Sub-Category', className: 'p-3' },
        { title: 'Price', className: 'p-3' },
        { title: 'Popular', className: 'p-3' },
        { title: 'Features', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'View', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="Pricing Plans" />

            <ButtonCreate href={route('admin.pricing-plan.create')} text="Add New" />

            <SortableTableWrapper items={items} reorderUrl={route('admin.pricing-plan.reorder')}>
                {(sortedItems) => (
                    <TableCard>
                        <Table>
                            <THead data={thead} />
                            <TBody>
                                {sortedItems.map((item) => (
                                    <SortableRow key={item.id} id={item.id}>
                                        <td className="p-3">{item.title}</td>
                                        <td className="p-3">{item.sub_category}</td>
                                        <td className="p-3">
                                            ₹{item.price} {item.price_suffix}
                                        </td>
                                        <td className="p-3">{item.is_popular == 1 ? 'yes' : '—'}</td>
                                        <td className="p-3">{item.features_count}</td>
                                        <td className="p-3">{item.is_active == 1 ? 'active' : 'inactive'}</td>
                                        <td className="p-3">
                                            <TextLink href={route('admin.pricing-plan.show', item.id)}>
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
