import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import type { VehicleDetail } from './types';

export default function VehicleDetailsTable({ data }: { data: VehicleDetail }) {
    const rows: [string, string | number | null][] = [
        ['Name', data.name],
        ['Slug', data.slug],
        ['Category', data.category_label],
        ['Seats', data.seats],
        ['Luggage Capacity', data.luggage_capacity],
        ['Air Conditioned', data.has_ac == 1 ? 'Yes' : 'No'],
        ['Rate per km', data.rate_per_km_formatted],
        ['Features', data.features.join(', ')],
        ['Inclusions', data.inclusions.join(', ')],
        ['Exclusions', data.exclusions.join(', ')],
        ['Description', data.description],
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
