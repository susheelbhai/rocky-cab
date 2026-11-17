// Cab home / booking — v2: booking card overlapping the hero bottom, with a call / WhatsApp strip beside the heading.
import { usePage } from '@inertiajs/react';
import { MessageCircle, Phone } from 'lucide-react';
import { Container } from '@/components/ui/layout/container';
import BookingForm from '../../booking/BookingForm';
import type { BookingPayload } from '../../booking/types';

type BookingHomeData = Omit<BookingPayload, 'defaults' | 'pickupSource' | 'dropSource'> & {
    citySource: BookingPayload['pickupSource'];
};

interface BookingPageProps {
    appData?: { phone?: string; whatsapp?: string };
    whatsappGreeting?: string;
}

export default function BookingV2({ data }: { data: BookingHomeData }) {
    const { appData, whatsappGreeting } = usePage().props as unknown as BookingPageProps;
    const phone = appData?.phone ?? '';
    const whatsappDigits = (appData?.whatsapp ?? '').replace(/\D/g, '');

    const booking: BookingPayload = {
        defaults: {},
        pickupSource: data.citySource,
        dropSource: data.citySource,
        vehicleSource: data.vehicleSource,
        tripTypeOptions: data.tripTypeOptions,
    };

    return (
        <section id="booking" className="relative z-10 -mt-12 scroll-mt-24 pb-12 md:-mt-20">
            <Container>
                <div className="mx-auto max-w-5xl rounded-div border border-border bg-card p-6 text-card-foreground shadow-xl md:p-8">
                    <div className="mb-6 flex flex-col gap-4 border-b border-border pb-5 md:flex-row md:items-center md:justify-between">
                        <div>
                            <span className="text-xs font-semibold tracking-wider text-primary uppercase">Instant fare quote</span>
                            <h2 className="mt-1 text-2xl font-bold text-foreground md:text-3xl">Book Your Cab</h2>
                        </div>
                        {(phone || whatsappDigits) && (
                            <div className="flex flex-wrap gap-3">
                                {phone && (
                                    <a
                                        href={`tel:${phone}`}
                                        className="inline-flex cursor-pointer items-center gap-2 rounded-button border border-primary px-4 py-2 text-sm font-medium text-primary transition hover:bg-primary hover:text-primary-foreground"
                                    >
                                        <Phone className="h-4 w-4" />
                                        <span>{phone}</span>
                                    </a>
                                )}
                                {whatsappDigits && (
                                    <a
                                        href={`https://wa.me/${whatsappDigits}?text=${encodeURIComponent(whatsappGreeting ?? '')}`}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="inline-flex cursor-pointer items-center gap-2 rounded-button bg-success px-4 py-2 text-sm font-medium text-success-foreground transition hover:bg-success/90"
                                    >
                                        <MessageCircle className="h-4 w-4" />
                                        <span>WhatsApp</span>
                                    </a>
                                )}
                            </div>
                        )}
                    </div>
                    <BookingForm booking={booking} />
                </div>
            </Container>
        </section>
    );
}
