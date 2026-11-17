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
import { type SharedData } from '@/types';

interface FaqData {
    id: number;
    category: { title: string };
    question: string;
    is_active: number;
    created_date: string;
}

interface PageProps extends SharedData {
    data: {
        data: FaqData[];
        [key: string]: unknown;
    };
}

export default function Index() {
    const data = usePage<PageProps>().props.data;
    const items = data?.data || [];

    const thead = [
        { title: 'Category', className: 'p-3' },
        { title: 'Question', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'Created', className: 'p-3' },
        { title: 'View', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="Faq" />
            <ButtonCreate href={route('admin.faq.create')} text="Add New" />

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        {items.map((faq: FaqData) => (
                            <tr key={faq.id} className="border-t border-gray-200">
                                <td className="p-3">{faq.category.title}</td>
                                <td className="p-3">{faq.question}</td>
                                <td className="p-3">{faq.is_active == 1 ? 'active' : 'inactive'}</td>
                                <td className="p-3">{faq.created_date}</td>
                                <td className="p-3">
                                    <TextLink href={route('admin.faq.show', faq.id)}>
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
