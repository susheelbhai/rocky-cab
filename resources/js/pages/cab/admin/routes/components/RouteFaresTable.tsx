import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import type { RouteDetail } from './types';

const thead = [
    { title: 'Vehicle', className: 'p-3' },
    { title: 'Fare', className: 'p-3' },
];

export default function RouteFaresTable({ fares }: { fares: RouteDetail['fares'] }) {
    return (
        <TableCard>
            <Table>
                <THead data={thead} />
                <TBody>
                    {fares.length === 0 && (
                        <tr className="border-t border-border">
                            <td className="p-3 text-muted-foreground" colSpan={2}>
                                No fares set
                            </td>
                        </tr>
                    )}
                    {fares.map((fare, index) => (
                        <tr key={index} className="border-t border-border">
                            <td className="p-3">{fare.vehicle}</td>
                            <td className="p-3">{fare.amount_formatted}</td>
                        </tr>
                    ))}
                </TBody>
            </Table>
        </TableCard>
    );
}
