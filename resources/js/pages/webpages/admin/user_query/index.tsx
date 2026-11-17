import { Head, usePage } from '@inertiajs/react';
import { Eye } from 'lucide-react';
import SearchInput from '@/components/table/search-input';
import Pagination from '@/components/table/pagination';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import Button from '@/components/ui/button/button';
import ExportButton from '@/components/ui/export-button';
import AppLayout from '@/layouts/admin/app-layout';
import { useTableSearch } from '@/hooks/use-table-search';
import { type SharedData } from '@/types';

export default function Index() {
    const { data, filters } = usePage<SharedData>().props as any;
    const queries = data?.data || [];
    const { search, setSearch } = useTableSearch('admin.userQuery.index', filters?.search ?? '');

    const thead = [
        { title: 'ID', className: 'p-3' },
        { title: 'Name', className: 'p-3' },
        { title: 'Subject', className: 'p-3' },
        { title: 'Phone', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'View', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="User Query" />

            <div className="mb-4 flex flex-wrap items-center justify-end gap-3">
                <ExportButton routeName="admin.userQuery.export" />
                <SearchInput value={search} onChange={setSearch} placeholder="Search by name, email or phone..." />
            </div>

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        {queries.length === 0 ? (
                            <tr>
                                <td colSpan={6} className="p-6 text-center text-sm text-muted-foreground">No queries found.</td>
                            </tr>
                        ) : (
                            queries.map((user: any) => (
                                <tr key={user.id} className="border-t border-border">
                                    <td className="p-3">{user.id}</td>
                                    <td className="p-3">{user.name}</td>
                                    <td className="p-3">{user.subject}</td>
                                    <td className="p-3">
                                        {user.phone ? (
                                            <a href={`tel:${user.phone}`} className="cursor-pointer text-primary underline">
                                                {user.phone}
                                            </a>
                                        ) : '—'}
                                    </td>
                                    <td className="p-3">{user.status?.name ?? '—'}</td>
                                    <td className="p-3 text-right">
                                        <Button
                                            href={route('admin.userQuery.show', user.id)}
                                            className="bg-transparent text-primary hover:bg-transparent hover:text-primary/80"
                                        >
                                            <Eye />
                                        </Button>
                                    </td>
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
