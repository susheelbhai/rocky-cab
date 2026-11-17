import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import type { CityDetail } from './types';

export default function CityDetailsTable({ data }: { data: CityDetail }) {
    const rows: [string, string | number][] = [
        ['Name', data.name],
        ['Slug', data.slug],
        ['Sort Order', data.sort_order],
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
