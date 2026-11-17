// Cab Route Detail Fares v1 — fare table per vehicle with disclaimer
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import { Container } from '@/components/ui/layout/container';
import { type RouteDetailFaresProps } from '../types';

const thead = [
    { title: 'Vehicle', className: 'p-3' },
    { title: 'Category', className: 'p-3' },
    { title: 'Estimated Fare', className: 'p-3' },
];

export default function FaresV1({ fareRows }: RouteDetailFaresProps) {
    if (fareRows.length === 0) {
        return null;
    }

    return (
        <section className="pb-12">
            <Container>
                <h2 className="mb-4 text-2xl font-bold">Fares</h2>
                <TableCard>
                    <Table>
                        <THead data={thead} />
                        <TBody>
                            {fareRows.map((row) => (
                                <tr key={row.vehicle_slug} className="border-t border-border">
                                    <td className="p-3">{row.vehicle}</td>
                                    <td className="p-3">{row.category}</td>
                                    <td className="p-3 font-semibold">{row.amount_formatted}</td>
                                </tr>
                            ))}
                        </TBody>
                    </Table>
                </TableCard>
                {fareRows[0].disclaimer && <p className="mt-3 text-sm text-muted-foreground">{fareRows[0].disclaimer}</p>}
            </Container>
        </section>
    );
}
