import { Head, usePage } from '@inertiajs/react';
import Button from '@/components/ui/button/button';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';

interface TeamData {
    id: number;
    name: string;
    designation: string;
    is_active: number;
    image: string;
}

interface TeamShowPageProps extends SharedData {
    data: TeamData;
}

export default function Dashboard() {
    const team = usePage<TeamShowPageProps>().props.data || {} as TeamData;
    const thead = [
        { title: 'Team Detail', className: 'p-3' },
        { title: '', className: 'p-3' },
    ];
    return (
        <AppLayout>
            <Head title="Team Detail" />

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        <tr className="border-y border-gray-200">
                            <td className="p-3">Name</td>
                            <td className="p-3">{team.name}</td>
                        </tr>
                        <tr className="border-y border-gray-200">
                            <td className="p-3">Designation</td>
                            <td className="p-3">{team.designation}</td>
                        </tr>
                        <tr className="border-y border-gray-200">
                            <td className="p-3">Image</td>
                            <td className="p-3">
                                <img src={`${team.image}`} alt="" width={320} />
                            </td>
                        </tr>
                        <tr className="border-y border-gray-200">
                            <td className="p-3">Status</td>
                            <td className="p-3">{team.is_active == 1 ? 'active' : 'inactive'}</td>
                        </tr>
                        <tr>
                            <td className="p-3" colSpan={2}>
                                <div className="grid grid-cols-2 gap-3">
                                    <Button href={route('admin.team.edit', team.id)} size="full">Edit</Button>
                                    <Button
                                        method="delete"
                                        href={route('admin.team.destroy', team.id)}
                                        style="destructive"
                                        size="full"
                                        confirmTitle="Delete this team member?"
                                        confirmText="This action cannot be undone."
                                        confirmButtonText="Yes, delete it"
                                    >Delete</Button>
                                </div>
                            </td>
                        </tr>

                    </TBody>
                </Table>
            </TableCard>
        </AppLayout>
    );
}
