import { Head, usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';
import type { VehicleDetail } from './components/types';
import VehicleActions from './components/VehicleActions';
import VehicleDetailsTable from './components/VehicleDetailsTable';
import VehicleImagesSection from './components/VehicleImagesSection';

interface PageProps extends SharedData {
    data: VehicleDetail;
}

export default function Show() {
    const { data } = usePage<PageProps>().props;

    return (
        <AppLayout>
            <Head title={data.name} />
            <VehicleDetailsTable data={data} />
            <VehicleImagesSection data={data} />
            <VehicleActions id={data.id} />
        </AppLayout>
    );
}
