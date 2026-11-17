import { Head, usePage } from '@inertiajs/react';
import ButtonCreate from '@/components/ui/button/button-create';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';
import type { Paginated, VehicleRow } from './components/types';
import VehicleTable from './components/VehicleTable';

interface PageProps extends SharedData {
    data: Paginated<VehicleRow>;
}

export default function Index() {
    const { data } = usePage<PageProps>().props;

    return (
        <AppLayout>
            <Head title="Cab Vehicles" />
            <ButtonCreate href={route('admin.cab.vehicles.create')} text="Add New" />
            <VehicleTable data={data} />
        </AppLayout>
    );
}
