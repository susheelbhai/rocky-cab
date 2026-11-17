import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import type { EnquiryDetail } from './types';

export default function EnquiryDetailsTable({ data }: { data: EnquiryDetail }) {
    const rows: [string, string | null][] = [
        ['Name', data.name],
        ['Phone', data.phone],
        ['Pickup City', data.pickup_city],
        ['Drop City', data.drop_city],
        ['Route', data.route],
        ['Vehicle', data.vehicle],
        ['Trip Type', data.trip_type_label],
        ['Travel Date', data.travel_date],
        ['Travel Time', data.travel_time],
        ['Message', data.message],
        ['Status', data.status_label],
        ['Received', data.created_date_time],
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
