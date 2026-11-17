// Cab Route Detail Booking v1 — booking form with the route preselected
import { Container } from '@/components/ui/layout/container';
import BookingForm from '../../../booking/BookingForm';
import { type RouteDetailBookingProps } from '../types';

export default function BookingV1({ booking }: RouteDetailBookingProps) {
    return (
        <section id="booking" className="pb-16">
            <Container>
                <h2 className="mb-4 text-2xl font-bold">Book This Route</h2>
                <div className="rounded-div border border-border bg-card p-6">
                    <BookingForm booking={booking} />
                </div>
            </Container>
        </section>
    );
}
