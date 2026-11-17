import { Head, usePage } from '@inertiajs/react';
import { Eye } from 'lucide-react';
import SearchInput from '@/components/table/search-input';
import Pagination from '@/components/table/pagination';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import TextLink from '@/components/ui/button/text-link';
import ButtonCreate from '@/components/ui/button/button-create';
import AppLayout from '@/layouts/admin/app-layout';
import { useTableSearch } from '@/hooks/use-table-search';
import { type SharedData } from '@/types';

export default function Index() {
    const { data, filters } = usePage<SharedData>().props as any;
    const items = data?.data || [];
    const { search, setSearch } = useTableSearch('admin.portfolio.index', filters?.search ?? '');

    const thead = [
        { title: 'Name', className: 'p-3' },
        { title: 'Url', className: 'p-3' },
        { title: 'Logo', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'View', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="Portfolio" />

            <div className="mb-4 flex flex-wrap items-center justify-between gap-3">
                <ButtonCreate href={route('admin.portfolio.create')} text="Add New" />
                <SearchInput value={search} onChange={setSearch} placeholder="Search by name or URL..." />
            </div>

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        {items.length === 0 ? (
                            <tr>
                                <td colSpan={5} className="p-6 text-center text-sm text-muted-foreground">No portfolio items found.</td>
                            </tr>
                        ) : (
                            items.map((portfolio: any) => (
                                <tr key={portfolio.id} className="border-t border-gray-200">
                                    <td className="p-3">{portfolio.name}</td>
                                    <td className="p-3">{portfolio.url}</td>
                                    <td className="p-3">
                                        <img src={`${portfolio.logo}`} alt="" width={48} />
                                    </td>
                                    <td className="p-3">{portfolio.is_active == 1 ? 'active' : 'inactive'}</td>
                                    <td className="p-3">
                                        <TextLink href={route('admin.portfolio.show', portfolio.id)}>
                                            <Eye className="h-4 w-4" />
                                        </TextLink>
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
