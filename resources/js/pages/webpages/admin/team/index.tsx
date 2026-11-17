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
    const { search, setSearch } = useTableSearch('admin.team.index', filters?.search ?? '');

    const thead = [
        { title: 'Name', className: 'p-3' },
        { title: 'Designation', className: 'p-3' },
        { title: 'Image', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'View', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="Team" />

            <div className="mb-4 flex flex-wrap items-center justify-between gap-3">
                <ButtonCreate href={route('admin.team.create')} text="Add New" />
                <SearchInput value={search} onChange={setSearch} placeholder="Search by name or designation..." />
            </div>

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        {items.length === 0 ? (
                            <tr>
                                <td colSpan={5} className="p-6 text-center text-sm text-muted-foreground">No team members found.</td>
                            </tr>
                        ) : (
                            items.map((team: any) => (
                                <tr key={team.id} className="border-t border-gray-200">
                                    <td className="p-3">{team.name}</td>
                                    <td className="p-3">{team.designation}</td>
                                    <td className="p-3">
                                        <img src={team.image_thumb || team.image} alt="" width={48} />
                                    </td>
                                    <td className="p-3">{team.is_active == 1 ? 'active' : 'inactive'}</td>
                                    <td className="p-3">
                                        <TextLink href={route('admin.team.show', team.id)}>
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
