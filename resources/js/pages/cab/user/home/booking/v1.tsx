// Cab home / booking — v1: centered card embedding the quick booking form.
import { Container } from '@/components/ui/layout/container';
import BookingForm from '../../booking/BookingForm';
import type { BookingPayload } from '../../booking/types';

type BookingHomeData = Omit<BookingPayload, 'defaults' | 'pickupSource' | 'dropSource'> & {
    citySource: BookingPayload['pickupSource'];
};

export default function BookingV1({ data }: { data: BookingHomeData }) {
    const booking: BookingPayload = {
        defaults: {},
        pickupSource: data.citySource,
        dropSource: data.citySource,
        vehicleSource: data.vehicleSource,
        tripTypeOptions: data.tripTypeOptions,
    };

    return (
        <section id="booking" className="bg-background2 py-10">
            <Container>
                <div className="mx-auto max-w-3xl rounded-div border border-border bg-card p-6 text-card-foreground">
                    <h2 className="mb-4 text-2xl font-semibold text-foreground">Book Your Cab</h2>
                    <BookingForm booking={booking} />
                </div>
            </Container>
        </section>
    );
}
