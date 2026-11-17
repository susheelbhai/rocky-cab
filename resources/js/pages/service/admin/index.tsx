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

interface ServiceIndexData {
    id: number;
    title: string;
    short_description: string;
    category: string;
    is_active: number;
    sort_order: number;
    display_img: string;
}

interface PageProps extends SharedData {
    data: {
        data: ServiceIndexData[];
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
        { title: 'Description', className: 'p-3' },
        { title: 'Image', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'View', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="Service" />

            <ButtonCreate href={route('admin.service.create')} text="Add New" />

            <SortableTableWrapper items={items} reorderUrl={route('admin.service.reorder')}>
                {(sortedItems) => (
                    <TableCard>
                        <Table>
                            <THead data={thead} />
                            <TBody>
                                {sortedItems.map((service) => (
                                    <SortableRow key={service.id} id={service.id}>
                                        <td className="p-3">{service.title}</td>
                                        <td className="p-3">{service.category}</td>
                                        <td className="p-3">{service.short_description}</td>
                                        <td className="p-3">
                                            {service.display_img && <img src={service.display_img} alt="" width={48} />}
                                        </td>
                                        <td className="p-3">{service.is_active == 1 ? 'active' : 'inactive'}</td>
                                        <td className="p-3">
                                            <TextLink href={route('admin.service.show', service.id)}>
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
