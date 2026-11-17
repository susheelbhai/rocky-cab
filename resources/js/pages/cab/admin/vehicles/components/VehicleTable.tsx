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
import type { Paginated, VehicleRow } from './types';

const thead = [
    { title: '', className: 'w-10 p-3' },
    { title: 'Name', className: 'p-3' },
    { title: 'Image', className: 'p-3' },
    { title: 'Category', className: 'p-3' },
    { title: 'Seats', className: 'p-3' },
    { title: 'Rate / km', className: 'p-3' },
    { title: 'Featured', className: 'p-3' },
    { title: 'Status', className: 'p-3' },
    { title: 'Actions', className: 'p-3' },
];

export default function VehicleTable({ data }: { data: Paginated<VehicleRow> }) {
    const items = data?.data || [];

    return (
        <SortableTableWrapper items={items} reorderUrl={route('admin.cab.vehicles.reorder')}>
            {(sortedItems) => (
                <TableCard>
                    <Table>
                        <THead data={thead} />
                        <TBody>
                            {sortedItems.map((item) => (
                                <SortableRow key={item.id} id={item.id}>
                                    <td className="p-3">{item.name}</td>
                                    <td className="p-3">
                                        <img src={item.display_img} alt="" width={48} />
                                    </td>
                                    <td className="p-3">{item.category_label}</td>
                                    <td className="p-3">{item.seats}</td>
                                    <td className="p-3">{item.rate_per_km_formatted}</td>
                                    <td className="p-3">{item.is_featured == 1 ? 'yes' : '—'}</td>
                                    <td className="p-3">{item.is_active == 1 ? 'active' : 'inactive'}</td>
                                    <td className="p-3">
                                        <div className="flex items-center gap-3">
                                            <TextLink href={route('admin.cab.vehicles.show', item.id)}>
                                                <Eye className="h-4 w-4" />
                                            </TextLink>
                                            <TextLink href={route('admin.cab.vehicles.edit', item.id)}>
                                                <Pencil className="h-4 w-4" />
                                            </TextLink>
                                            <Button
                                                method="delete"
                                                href={route('admin.cab.vehicles.destroy', item.id)}
                                                style="destructive"
                                                size="small"
                                                confirmTitle="Delete this vehicle?"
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
