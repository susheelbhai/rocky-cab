import { usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/user/app-layout';
import BookingSection from './detail/booking';
import FaresSection from './detail/fares';
import LayoutSection from './detail/layout';
import { type RouteShowPageProps } from './detail/types';

export default function RouteShow() {
    const { data, fareRows, relatedRoutes, booking, sections = {} } = usePage().props as unknown as RouteShowPageProps;

    return (
        <AppLayout title={data.title}>
            <div className="min-h-screen bg-background text-foreground">
                {sections.layout && <LayoutSection data={data} relatedRoutes={relatedRoutes} />}
                {sections.fares && <FaresSection fareRows={fareRows} />}
                {sections.booking && <BookingSection booking={booking} />}
            </div>
        </AppLayout>
    );
}
