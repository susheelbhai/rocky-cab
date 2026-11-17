import { Head, usePage } from '@inertiajs/react';
import EditRow from '@/components/table/edit-row';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';

interface PlanDetail {
    id: number;
    title: string;
    description: string;
    old_price: string | null;
    price: string;
    price_suffix: string | null;
    is_popular: number;
    button_text: string | null;
    is_active: number;
    created_date: string;
    sub_category: { title: string; category: { title: string } | null } | null;
    features: string[] | null;
}

interface PageProps extends SharedData {
    data: PlanDetail;
}

export default function Show() {
    const { data } = usePage<PageProps>().props;
    const thead = [{ title: 'Pricing Plan', className: 'p-3', colSpan: 2 }];

    return (
        <AppLayout>
            <Head title="Pricing Plan Detail" />

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Category › Sub-Category</td>
                            <td className="p-3">
                                {data.sub_category?.category?.title} › {data.sub_category?.title}
                            </td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Title</td>
                            <td className="p-3">{data.title}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Description</td>
                            <td className="p-3">{data.description}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Price</td>
                            <td className="p-3">
                                {data.old_price && <span className="mr-2 text-muted-foreground line-through">₹{data.old_price}</span>}
                                <span className="font-semibold">₹{data.price}</span> {data.price_suffix}
                            </td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Most Popular</td>
                            <td className="p-3">{data.is_popular == 1 ? 'yes' : 'no'}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Features</td>
                            <td className="p-3">
                                <ul className="list-inside list-disc">
                                    {(data.features ?? []).map((f, i) => (
                                        <li key={i}>{f}</li>
                                    ))}
                                </ul>
                            </td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Status</td>
                            <td className="p-3">{data.is_active == 1 ? 'active' : 'inactive'}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Created</td>
                            <td className="p-3">{data.created_date}</td>
                        </tr>
                        <EditRow href={route('admin.pricing-plan.edit', data.id)}>Edit</EditRow>
                    </TBody>
                </Table>
            </TableCard>
        </AppLayout>
    );
}
