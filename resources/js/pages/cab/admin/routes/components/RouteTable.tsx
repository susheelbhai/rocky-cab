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
import type { Paginated, RouteRow } from './types';

const thead = [
    { title: '', className: 'w-10 p-3' },
    { title: 'Route', className: 'p-3' },
    { title: 'Distance', className: 'p-3' },
    { title: 'Duration', className: 'p-3' },
    { title: 'Starting Fare', className: 'p-3' },
    { title: 'Featured', className: 'p-3' },
    { title: 'Status', className: 'p-3' },
    { title: 'Actions', className: 'p-3' },
];

export default function RouteTable({ data }: { data: Paginated<RouteRow> }) {
    const items = data?.data || [];

    return (
        <SortableTableWrapper items={items} reorderUrl={route('admin.cab.routes.reorder')}>
            {(sortedItems) => (
                <TableCard>
                    <Table>
                        <THead data={thead} />
                        <TBody>
                            {sortedItems.map((item) => (
                                <SortableRow key={item.id} id={item.id}>
                                    <td className="p-3">{item.title}</td>
                                    <td className="p-3">{item.distance_label}</td>
                                    <td className="p-3">{item.duration_label}</td>
                                    <td className="p-3">{item.starting_fare_formatted}</td>
                                    <td className="p-3">{item.is_featured == 1 ? 'yes' : '—'}</td>
                                    <td className="p-3">{item.is_active == 1 ? 'active' : 'inactive'}</td>
                                    <td className="p-3">
                                        <div className="flex items-center gap-3">
                                            <TextLink href={route('admin.cab.routes.show', item.id)}>
                                                <Eye className="h-4 w-4" />
                                            </TextLink>
                                            <TextLink href={route('admin.cab.routes.edit', item.id)}>
                                                <Pencil className="h-4 w-4" />
                                            </TextLink>
                                            <Button
                                                method="delete"
                                                href={route('admin.cab.routes.destroy', item.id)}
                                                style="destructive"
                                                size="small"
                                                confirmTitle="Delete this route?"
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
