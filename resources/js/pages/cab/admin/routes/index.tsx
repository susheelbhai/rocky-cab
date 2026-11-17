import { Head, usePage } from '@inertiajs/react';
import ButtonCreate from '@/components/ui/button/button-create';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';
import RouteTable from './components/RouteTable';
import type { Paginated, RouteRow } from './components/types';

interface PageProps extends SharedData {
    data: Paginated<RouteRow>;
}

export default function Index() {
    const { data } = usePage<PageProps>().props;

    return (
        <AppLayout>
            <Head title="Cab Routes" />
            <ButtonCreate href={route('admin.cab.routes.create')} text="Add New" />
            <RouteTable data={data} />
        </AppLayout>
    );
}
