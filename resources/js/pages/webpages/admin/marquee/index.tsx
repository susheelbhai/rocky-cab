import { Head, usePage } from '@inertiajs/react';
import { Pencil, Trash2 } from 'lucide-react';
import Pagination from '@/components/table/pagination';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import TextLink from '@/components/ui/button/text-link';
import Button from '@/components/ui/button/button';
import ButtonCreate from '@/components/ui/button/button-create';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';

interface MarqueeData {
    id: number;
    text: string;
    url: string | null;
    target: string;
    sort_order: number;
    is_active: number;
    created_date: string;
}

interface PageProps extends SharedData {
    data: {
        data: MarqueeData[];
        [key: string]: unknown;
    };
}

export default function Index() {
    const data = usePage<PageProps>().props.data;
    const items = data?.data || [];

    const thead = [
        { title: 'Text', className: 'p-3' },
        { title: 'URL', className: 'p-3' },
        { title: 'Target', className: 'p-3' },
        { title: 'Order', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'Edit', className: 'p-3' },
        { title: 'Delete', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="Marquee" />

            <ButtonCreate href={route('admin.marquee.create')} text="Add New" />

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        {items.map((item) => (
                            <tr key={item.id} className="border-t border-border">
                                <td className="p-3">{item.text}</td>
                                <td className="p-3">{item.url || '—'}</td>
                                <td className="p-3">{item.target}</td>
                                <td className="p-3">{item.sort_order}</td>
                                <td className="p-3">
                                    {item.is_active == 1 ? 'active' : 'inactive'}
                                </td>
                                <td className="p-3">
                                    <TextLink href={route('admin.marquee.edit', item.id)}>
                                        <Pencil className="h-4 w-4" />
                                    </TextLink>
                                </td>
                                <td className="p-3">
                                    <Button
                                        method="delete"
                                        href={route('admin.marquee.destroy', item.id)}
                                        style="destructive"
                                        size="small"
                                        confirmTitle="Delete this marquee item?"
                                        confirmText="This action cannot be undone."
                                        confirmButtonText="Yes, delete"
                                    >
                                        <Trash2 className="h-4 w-4" />
                                    </Button>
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
