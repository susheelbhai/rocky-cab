import { Eye, Pencil, Trash2 } from 'lucide-react';
import Pagination from '@/components/table/pagination';
import SortableRow from '@/components/table/sortable-row';
import SortableTableWrapper from '@/components/table/sortable-table-wrapper';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import Button from '@/components/ui/button/button';
import TextLink from '@/components/ui/button/text-link';
import type { CityRow, Paginated } from './types';

const thead = [
    { title: '', className: 'w-10 p-3' },
    { title: 'Name', className: 'p-3' },
    { title: 'Slug', className: 'p-3' },
    { title: 'Sort Order', className: 'p-3' },
    { title: 'Status', className: 'p-3' },
    { title: 'Actions', className: 'p-3' },
];

export default function CityTable({ data }: { data: Paginated<CityRow> }) {
    const items = data?.data || [];

    return (
        <SortableTableWrapper items={items} reorderUrl={route('admin.cab.cities.reorder')}>
            {(sortedItems) => (
                <TableCard>
                    <Table>
                        <THead data={thead} />
                        <TBody>
                            {sortedItems.map((item) => (
                                <SortableRow key={item.id} id={item.id}>
                                    <td className="p-3">{item.name}</td>
                                    <td className="p-3">{item.slug}</td>
                                    <td className="p-3">{item.sort_order}</td>
                                    <td className="p-3">{item.is_active == 1 ? 'active' : 'inactive'}</td>
                                    <td className="p-3">
                                        <div className="flex items-center gap-3">
                                            <TextLink href={route('admin.cab.cities.show', item.id)}>
                                                <Eye className="h-4 w-4" />
                                            </TextLink>
                                            <TextLink href={route('admin.cab.cities.edit', item.id)}>
                                                <Pencil className="h-4 w-4" />
                                            </TextLink>
                                            <Button
                                                method="delete"
                                                href={route('admin.cab.cities.destroy', item.id)}
                                                style="destructive"
                                                size="small"
                                                confirmTitle="Delete this city?"
                                                confirmText="This action cannot be undone."
                                                confirmButtonText="Yes, delete"
                                            >
                                                <Trash2 className="h-4 w-4" />
                                            </Button>
                                        </div>
                                    </td>
                                </SortableRow>
                            ))}
                        </TBody>
                    </Table>
                    <Pagination data={data} />
                </TableCard>
            )}
        </SortableTableWrapper>
    );
}
