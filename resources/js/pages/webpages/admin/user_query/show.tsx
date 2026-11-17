import { Head, usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';
import { type Status, type UserQueryData } from './components/types';
import DetailsTable from './components/DetailsTable';
import StatusForm from './components/StatusForm';

export default function Show() {
    const { data, statuses } = usePage<SharedData>().props as unknown as {
        data: UserQueryData;
        statuses: Status[];
    };

    return (
        <AppLayout>
            <Head title="User Query Detail" />
            <DetailsTable data={data} />
            <StatusForm
                currentStatusId={data.status_id}
                statuses={statuses}
                updateUrl={route('admin.userQuery.update', data.id)}
            />
        </AppLayout>
    );
}
