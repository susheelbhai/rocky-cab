import { Head, usePage } from '@inertiajs/react';
import { Eye } from 'lucide-react';
import Pagination from '@/components/table/pagination';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import TextLink from '@/components/ui/button/text-link';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';

interface OrderRow {
    id: number;
    name: string;
    email: string;
    phone: string;
    plan_title: string;
    price: string;
    status: string;
    created_date: string;
}

interface PageProps extends SharedData {
    data: {
        data: OrderRow[];
        [key: string]: unknown;
    };
}

export default function Index() {
    const data = usePage<PageProps>().props.data;
    const items = data?.data || [];

    const thead = [
        { title: 'Customer', className: 'p-3' },
        { title: 'Plan', className: 'p-3' },
        { title: 'Price', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'Date', className: 'p-3' },
        { title: 'View', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="Pricing Orders" />

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        {items.length > 0 ? (
                            items.map((item) => (
                                <tr key={item.id} className="border-t border-border">
                                    <td className="p-3">
                                        <div className="font-medium">{item.name}</div>
                                        <div className="text-sm text-muted-foreground">{item.email}</div>
                                        <div className="text-sm text-muted-foreground">{item.phone}</div>
                                    </td>
                                    <td className="p-3">{item.plan_title}</td>
                                    <td className="p-3">{item.price}</td>
                                    <td className="p-3">
                                        <span className="rounded-button bg-muted px-2 py-1 text-xs capitalize text-muted-foreground">{item.status}</span>
                                    </td>
                                    <td className="p-3">{item.created_date}</td>
                                    <td className="p-3">
                                        <TextLink href={route('admin.pricing-order.show', item.id)}>
                                            <Eye className="h-4 w-4" />
                                        </TextLink>
                                    </td>
                                </tr>
                            ))
                        ) : (
                            <tr className="border-t border-border">
                                <td colSpan={6} className="p-3">
                                    <div className="py-4 text-center text-muted-foreground">No orders found.</div>
                                </td>
                            </tr>
                        )}
                    </TBody>
                </Table>
                <Pagination data={data} />
            </TableCard>
        </AppLayout>
    );
}
