import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import { type PricingOrderDetail } from './types';

export default function DetailsTable({ data }: { data: PricingOrderDetail }) {
    const breadcrumb = [data.category_title, data.sub_category_title].filter(Boolean).join(' › ');

    return (
        <TableCard>
            <Table>
                <THead data={[{ title: `Order #${data.id}`, className: 'p-3', colSpan: 2 }]} />
                <TBody>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Plan</td>
                        <td className="p-3">
                            {breadcrumb && <div className="text-xs uppercase text-muted-foreground">{breadcrumb}</div>}
                            <div className="font-semibold">{data.plan_title}</div>
                        </td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Price</td>
                        <td className="p-3">{data.price}</td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Status</td>
                        <td className="p-3">
                            <span className="rounded-button bg-muted px-2 py-1 text-xs capitalize text-muted-foreground">{data.status}</span>
                        </td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Name</td>
                        <td className="p-3">{data.name}</td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Email</td>
                        <td className="p-3">{data.email}</td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Phone</td>
                        <td className="p-3">{data.phone}</td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Company</td>
                        <td className="p-3">{data.company || '—'}</td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Address</td>
                        <td className="p-3">
                            {[data.address, data.city, data.state, data.pin_code].filter(Boolean).join(', ') || '—'}
                        </td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Notes</td>
                        <td className="p-3">{data.notes || '—'}</td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Submitted</td>
                        <td className="p-3">{data.created_date_time}</td>
                    </tr>
                </TBody>
            </Table>
        </TableCard>
    );
}
