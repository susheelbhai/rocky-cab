import { Head, usePage } from '@inertiajs/react';
import Button from '@/components/ui/button/button';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';

interface ImportantLinkData {
    id: number;
    name: string;
    href: string;
    is_active: number;
}

interface ImportantLinkShowPageProps extends SharedData {
    data: ImportantLinkData;
}

export default function Dashboard() {
    const important_links = usePage<ImportantLinkShowPageProps>().props.data || {} as ImportantLinkData;
    const thead = [
        { title: 'Important Link Detail', className: 'p-3' },
        { title: '', className: 'p-3' },
    ];
    return (
        <AppLayout>
            <Head title="Important Link Detail" />

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        <tr className="border-y border-gray-200">
                            <td className="p-3">Title</td>
                            <td className="p-3">{important_links.name}</td>
                        </tr>
                        <tr className="border-y border-gray-200">
                            <td className="p-3">Href</td>
                            <td className="p-3">{important_links.href}</td>
                        </tr>
                        <tr className="border-y border-gray-200">
                            <td className="p-3">Status</td>
                            <td className="p-3">{important_links.is_active == 1 ? 'active' : 'inactive'}</td>
                        </tr>
                        <tr>
                            <td className="p-3" colSpan={2}>
                                <div className="grid grid-cols-2 gap-3">
                                    <Button href={route('admin.important_links.edit', important_links.id)} size="full">Edit Important Link</Button>
                                    <Button
                                        method="delete"
                                        href={route('admin.important_links.destroy', important_links.id)}
                                        style="destructive"
                                        size="full"
                                        confirmTitle="Delete this important link?"
                                        confirmText="This action cannot be undone."
                                        confirmButtonText="Yes, delete it"
                                    >Delete Important Link</Button>
                                </div>
                            </td>
                        </tr>
                    </TBody>
                </Table>
            </TableCard>
        </AppLayout>
    );
}
