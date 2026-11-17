import { Head, usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';
import DetailsTable from './show/components/DetailsTable';
import OrderActions from './show/components/OrderActions';
import { type PricingOrderDetail } from './show/components/types';

export default function Show() {
    const { data } = usePage<SharedData>().props as unknown as { data: PricingOrderDetail };

    return (
        <AppLayout>
            <Head title={`Pricing Order #${data.id}`} />
            <DetailsTable data={data} />
            <OrderActions data={data} />
        </AppLayout>
    );
}
