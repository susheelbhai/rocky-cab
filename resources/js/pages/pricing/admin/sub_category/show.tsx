import { Head, usePage } from '@inertiajs/react';
import EditRow from '@/components/table/edit-row';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';

interface SubCategoryDetail {
    id: number;
    title: string;
    slug: string;
    short_description: string;
    is_default: number;
    plans_count: number;
    is_active: number;
    created_date: string;
    category: { title: string } | null;
}

interface PageProps extends SharedData {
    data: SubCategoryDetail;
}

export default function Show() {
    const { data } = usePage<PageProps>().props;
    const thead = [{ title: 'Pricing Sub-Category', className: 'p-3', colSpan: 2 }];

    return (
        <AppLayout>
            <Head title="Pricing Sub-Category Detail" />

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Category</td>
                            <td className="p-3">{data.category?.title}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Title</td>
                            <td className="p-3">{data.title}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Slug</td>
                            <td className="p-3">{data.slug}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Short Description</td>
                            <td className="p-3">{data.short_description}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Default</td>
                            <td className="p-3">{data.is_default == 1 ? 'yes' : 'no'}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Plans</td>
                            <td className="p-3">{data.plans_count}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Status</td>
                            <td className="p-3">{data.is_active == 1 ? 'active' : 'inactive'}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Created</td>
                            <td className="p-3">{data.created_date}</td>
                        </tr>
                        <EditRow href={route('admin.pricing-sub-category.edit', data.id)}>Edit</EditRow>
                    </TBody>
                </Table>
            </TableCard>
        </AppLayout>
    );
}
