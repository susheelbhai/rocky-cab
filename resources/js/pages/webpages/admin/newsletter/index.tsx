import { Head, usePage } from '@inertiajs/react';
import SearchInput from '@/components/table/search-input';
import Pagination from '@/components/table/pagination';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import ExportButton from '@/components/ui/export-button';
import AppLayout from '@/layouts/admin/app-layout';
import { useTableSearch } from '@/hooks/use-table-search';
import { type SharedData } from '@/types';

interface ItemData {
    id: number;
    email: string;
    is_active: number;
    created_date: string;
}

interface PageProps extends SharedData {
    data: {
        data: ItemData[];
        [key: string]: unknown;
    };
}

export default function Index() {
    const { data, filters } = usePage<PageProps>().props as any;
    const items = data?.data || [];
    const { search, setSearch } = useTableSearch('admin.newsletter.index', filters?.search ?? '');

    const thead = [
        { title: 'ID', className: 'p-3' },
        { title: 'Email', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'Subscribed On', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="Newsletter" />

            <div className="mb-4 flex flex-wrap items-center justify-end gap-3">
                <ExportButton routeName="admin.newsletter.export" />
                <SearchInput value={search} onChange={setSearch} placeholder="Search by email..." />
            </div>

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        {items.length === 0 ? (
                            <tr>
                                <td colSpan={4} className="p-6 text-center text-sm text-muted-foreground">No subscribers found.</td>
                            </tr>
                        ) : (
                            items.map((user: ItemData) => (
                                <tr key={user.id} className="border-t border-gray-200">
                                    <td className="p-3">{user.id}</td>
                                    <td className="p-3">{user.email}</td>
                                    <td className="p-3">{user.is_active == 1 ? 'active' : 'inactive'}</td>
                                    <td className="p-3">{user.created_date}</td>
                                </tr>
                            ))
                        )}
                    </TBody>
                </Table>
                <Pagination data={data} />
            </TableCard>
        </AppLayout>
    );
}
