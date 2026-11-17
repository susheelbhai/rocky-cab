import { Head, usePage } from '@inertiajs/react';
import EditRow from '@/components/table/edit-row';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';

interface CategoryDetail {
    id: number;
    title: string;
    slug: string;
    sub_categories_count: number;
    is_active: number;
    sort_order: number;
    created_date: string;
}

interface PageProps extends SharedData {
    data: CategoryDetail;
}

export default function Show() {
    const { data } = usePage<PageProps>().props;
    const thead = [{ title: 'Pricing Category', className: 'p-3', colSpan: 2 }];

    return (
        <AppLayout>
            <Head title="Pricing Category Detail" />

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Title</td>
                            <td className="p-3">{data.title}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Slug</td>
                            <td className="p-3">{data.slug}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Sub-Categories</td>
                            <td className="p-3">{data.sub_categories_count}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Status</td>
                            <td className="p-3">{data.is_active == 1 ? 'active' : 'inactive'}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Created</td>
                            <td className="p-3">{data.created_date}</td>
                        </tr>
                        <EditRow href={route('admin.pricing-category.edit', data.id)}>Edit</EditRow>
                    </TBody>
                </Table>
            </TableCard>
        </AppLayout>
    );
}
