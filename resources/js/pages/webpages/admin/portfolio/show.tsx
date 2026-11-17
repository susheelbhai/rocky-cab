import { Head, usePage } from '@inertiajs/react';
import Button from '@/components/ui/button/button';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';

interface PortfolioData {
    id: number;
    name: string;
    url: string;
    is_active: number;
    logo: string;
}

interface PortfolioShowPageProps extends SharedData {
    data: PortfolioData;
}

export default function Dashboard() {
    const portfolio = usePage<PortfolioShowPageProps>().props.data || {} as PortfolioData;
    const thead = [
        { title: 'Portfolio Detail', className: 'p-3' },
        { title: '', className: 'p-3' },
    ];
    return (
        <AppLayout>
            <Head title="Portfolio Detail" />

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        <tr className="border-y border-gray-200">
                            <td className="p-3">Name</td>
                            <td className="p-3">{portfolio.name}</td>
                        </tr>
                        <tr className="border-y border-gray-200">
                            <td className="p-3">Url</td>
                            <td className="p-3">{portfolio.url}</td>
                        </tr>
                        <tr className="border-y border-gray-200">
                            <td className="p-3">Logo</td>
                            <td className="p-3">
                                <img src={`${portfolio.logo}`} alt="" width={320} />
                            </td>
                        </tr>
                        <tr className="border-y border-gray-200">
                            <td className="p-3">Status</td>
                            <td className="p-3">{portfolio.is_active == 1 ? 'active' : 'inactive'}</td>
                        </tr>
                        <tr>
                            <td className="p-3" colSpan={2}>
                                <div className="grid grid-cols-2 gap-3">
                                    <Button href={route('admin.portfolio.edit', portfolio.id)} size="full">Edit Portfolio</Button>
                                    <Button
                                        method="delete"
                                        href={route('admin.portfolio.destroy', portfolio.id)}
                                        style="destructive"
                                        size="full"
                                        confirmTitle="Delete this portfolio?"
                                        confirmText="This action cannot be undone."
                                        confirmButtonText="Yes, delete it"
                                    >Delete Portfolio</Button>
                                </div>
                            </td>
                        </tr>

                    </TBody>
                </Table>
            </TableCard>
        </AppLayout>
    );
}
