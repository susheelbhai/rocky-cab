import { usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/user/app-layout';
import BookingSection from './detail/booking';
import { type FleetDetailPageProps } from './detail/components/types';
import GallerySection from './detail/gallery';
import LayoutSection from './detail/layout';

export default function FleetShow() {
    const { data, booking, sections } = usePage().props as unknown as FleetDetailPageProps;
    const enabled = sections ?? {};

    return (
        <AppLayout title={data.name}>
            <div className="bg-background text-foreground">
                {enabled.layout && <LayoutSection data={data} booking={booking} GalleryComponent={GallerySection} BookingComponent={BookingSection} />}
            </div>
        </AppLayout>
    );
}
