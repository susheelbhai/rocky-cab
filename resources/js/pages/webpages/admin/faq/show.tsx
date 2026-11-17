import { Head, usePage } from '@inertiajs/react';
import Button from '@/components/ui/button/button';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';

interface FaqData {
    id: number;
    question: string;
    answer: string;
    is_active: number;
    created_date: string;
    category: { title: string } | null;
}

interface PageProps extends SharedData {
    data: FaqData;
}

export default function Show() {
    const { data } = usePage<PageProps>().props as unknown as { data: FaqData };

    const thead = [
        { title: 'Faq Detail', className: 'p-3' },
        { title: '', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="Faq Detail" />

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Category</td>
                            <td className="p-3">{data.category?.title ?? '—'}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Question</td>
                            <td className="p-3">{data.question}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Answer</td>
                            <td className="p-3" dangerouslySetInnerHTML={{ __html: data.answer }} />
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Status</td>
                            <td className="p-3">{data.is_active === 1 ? 'Active' : 'Inactive'}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Created</td>
                            <td className="p-3">{data.created_date}</td>
                        </tr>
                    </TBody>
                </Table>
            </TableCard>

            <div className="mt-4 flex gap-4">
                <div className="w-1/2">
                    <Button
                        href={route('admin.faq.edit', data.id)}
                        text="Edit Faq"
                        style="primary"
                    />
                </div>
                <div className="w-1/2">
                    <Button
                        method="delete"
                        href={route('admin.faq.destroy', data.id)}
                        text="Delete Faq"
                        style="destructive"
                        confirmTitle="Delete this FAQ?"
                        confirmText="This action cannot be undone."
                        confirmButtonText="Yes, delete"
                    />
                </div>
            </div>
        </AppLayout>
    );
}
