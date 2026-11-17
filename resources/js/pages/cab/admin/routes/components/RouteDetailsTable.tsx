import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import type { RouteDetail } from './types';

export default function RouteDetailsTable({ data }: { data: RouteDetail }) {
    const rows: [string, string | number | null][] = [
        ['Route', data.title],
        ['Slug', data.slug],
        ['Distance', data.distance_label],
        ['Duration', data.duration_label],
        ['Starting Fare', data.starting_fare_formatted],
        ['Description', data.description],
        ['Travel Tips', data.travel_tips],
        ['Sort Order', data.sort_order],
        ['Featured', data.is_featured == 1 ? 'Yes' : 'No'],
        ['Status', data.is_active == 1 ? 'Active' : 'Inactive'],
        ['Created', data.created_date_time],
    ];

    return (
        <TableCard>
            <Table>
                <TBody>
                    {rows.map(([label, value]) => (
                        <tr key={label} className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">{label}</td>
                            <td className="p-3">{value}</td>
                        </tr>
                    ))}
                </TBody>
            </Table>
        </TableCard>
    );
}
