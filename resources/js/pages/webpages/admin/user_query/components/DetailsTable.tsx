import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import { type UserQueryData } from './types';

export default function DetailsTable({ data }: { data: UserQueryData }) {
    return (
        <TableCard>
            <Table>
                <TBody>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Name</td>
                        <td className="p-3">{data.name}</td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Email</td>
                        <td className="p-3">
                            {data.email ? (
                                <a href={`mailto:${data.email}`} className="cursor-pointer text-primary underline">
                                    {data.email}
                                </a>
                            ) : '—'}
                        </td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Phone</td>
                        <td className="p-3">
                            {data.phone ? (
                                <a href={`tel:${data.phone}`} className="cursor-pointer text-primary underline">
                                    {data.phone}
                                </a>
                            ) : '—'}
                        </td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Subject</td>
                        <td className="p-3">{data.subject}</td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Message</td>
                        <td className="p-3">{data.message}</td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Status</td>
                        <td className="p-3">{data.status?.name ?? '—'}</td>
                    </tr>
                    <tr className="border-t border-border">
                        <td className="p-3 font-medium text-muted-foreground">Created</td>
                        <td className="p-3">{data.created_date}</td>
                    </tr>
                </TBody>
            </Table>
        </TableCard>
    );
}
