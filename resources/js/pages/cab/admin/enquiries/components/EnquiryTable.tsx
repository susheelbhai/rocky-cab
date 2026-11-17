import { Eye, Trash2 } from 'lucide-react';
import Pagination from '@/components/table/pagination';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import Button from '@/components/ui/button/button';
import TextLink from '@/components/ui/button/text-link';
import type { EnquiryRow, Paginated } from './types';

const thead = [
    { title: 'Name', className: 'p-3' },
    { title: 'Phone', className: 'p-3' },
    { title: 'Route', className: 'p-3' },
    { title: 'Trip Type', className: 'p-3' },
    { title: 'Travel Date', className: 'p-3' },
    { title: 'Status', className: 'p-3' },
    { title: 'Received', className: 'p-3' },
    { title: 'Actions', className: 'p-3' },
];

export default function EnquiryTable({ data }: { data: Paginated<EnquiryRow> }) {
    const items = data?.data || [];

    return (
        <TableCard>
            <Table>
                <THead data={thead} />
                <TBody>
                    {items.length === 0 && (
                        <tr className="border-t border-border">
                            <td className="p-3 text-muted-foreground" colSpan={8}>
                                No enquiries found
                            </td>
                        </tr>
                    )}
                    {items.map((item) => (
                        <tr key={item.id} className="border-t border-border">
                            <td className="p-3">{item.name}</td>
                            <td className="p-3">{item.phone}</td>
                            <td className="p-3">
                                {item.pickup_city} → {item.drop_city}
                            </td>
                            <td className="p-3">{item.trip_type_label}</td>
                            <td className="p-3">
                                {item.travel_date}
                                {item.travel_time ? `, ${item.travel_time}` : ''}
                            </td>
                            <td className="p-3">{item.status_label}</td>
                            <td className="p-3">{item.created_date_time}</td>
                            <td className="p-3">
                                <div className="flex items-center gap-3">
                                    <TextLink href={route('admin.cab.enquiries.show', item.id)}>
                                        <Eye className="h-4 w-4" />
                                    </TextLink>
                                    <Button
                                        method="delete"
                                        href={route('admin.cab.enquiries.destroy', item.id)}
                                        style="destructive"
                                        size="small"
                                        confirmTitle="Delete this enquiry?"
                                        confirmText="This action cannot be undone."
                                        confirmButtonText="Yes, delete"
                                    >
                                        <Trash2 className="h-4 w-4" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    ))}
                </TBody>
            </Table>
            <Pagination data={data} />
        </TableCard>
    );
}
