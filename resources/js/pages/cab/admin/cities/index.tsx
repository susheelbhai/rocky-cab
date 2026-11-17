import { Head, usePage } from '@inertiajs/react';
import ButtonCreate from '@/components/ui/button/button-create';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';
import CityTable from './components/CityTable';
import type { CityRow, Paginated } from './components/types';

interface PageProps extends SharedData {
    data: Paginated<CityRow>;
}

export default function Index() {
    const { data } = usePage<PageProps>().props;

    return (
        <AppLayout>
            <Head title="Cities" />
            <ButtonCreate href={route('admin.cab.cities.create')} text="Add New" />
            <CityTable data={data} />
        </AppLayout>
    );
}
