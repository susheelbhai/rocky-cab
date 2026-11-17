import { Head, usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';
import CityActions from './components/CityActions';
import CityDetailsTable from './components/CityDetailsTable';
import type { CityDetail } from './components/types';

interface PageProps extends SharedData {
    data: CityDetail;
}

export default function Show() {
    const { data } = usePage<PageProps>().props;

    return (
        <AppLayout>
            <Head title={data.name} />
            <CityDetailsTable data={data} />
            <CityActions id={data.id} />
        </AppLayout>
    );
}
