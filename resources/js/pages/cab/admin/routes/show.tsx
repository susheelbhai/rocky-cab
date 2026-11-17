import { Head, usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';
import RouteActions from './components/RouteActions';
import RouteDetailsTable from './components/RouteDetailsTable';
import RouteFaresTable from './components/RouteFaresTable';
import type { RouteDetail } from './components/types';

interface PageProps extends SharedData {
    data: RouteDetail;
}

export default function Show() {
    const { data } = usePage<PageProps>().props;

    return (
        <AppLayout>
            <Head title={data.title} />
            <RouteDetailsTable data={data} />
            <RouteFaresTable fares={data.fares} />
            <RouteActions id={data.id} />
        </AppLayout>
    );
}
