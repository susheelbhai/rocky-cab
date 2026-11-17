// Cab home / cta — v1: full-width primary band with heading and Call / WhatsApp / Book Now buttons.
import { usePage } from '@inertiajs/react';
import { CalendarCheck, MessageCircle, Phone } from 'lucide-react';
import { Container } from '@/components/ui/layout/container';

interface CtaData {
    heading: string;
    description?: string;
}

interface CtaPageProps {
    appData?: { phone?: string; whatsapp?: string };
    whatsappGreeting?: string;
}

export default function CtaV1({ data }: { data: CtaData }) {
    const { appData, whatsappGreeting } = usePage().props as unknown as CtaPageProps;
    const phone = appData?.phone ?? '';
    const whatsappDigits = (appData?.whatsapp ?? '').replace(/\D/g, '');

    return (
        <section className="bg-primary py-14 text-primary-foreground md:py-20">
            <Container className="flex flex-col items-center gap-8 text-center md:flex-row md:justify-between md:text-left">
                <div className="max-w-xl">
                    <h2 className="text-3xl font-bold md:text-4xl">{data.heading}</h2>
                    {data.description && <p className="mt-3 text-primary-foreground/80">{data.description}</p>}
                </div>
                <div className="flex flex-wrap justify-center gap-3">
                    {phone && (
                        <a
                            href={`tel:${phone}`}
                            className="inline-flex cursor-pointer items-center gap-2 rounded-button bg-card px-5 py-3 font-semibold text-foreground transition hover:bg-card/90"
                        >
                            <Phone className="h-4 w-4" />
                            <span>Call Now</span>
                        </a>
                    )}
                    {whatsappDigits && (
                        <a
                            href={`https://wa.me/${whatsappDigits}?text=${encodeURIComponent(whatsappGreeting ?? '')}`}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="inline-flex cursor-pointer items-center gap-2 rounded-button bg-success px-5 py-3 font-semibold text-success-foreground transition hover:bg-success/90"
                        >
                            <MessageCircle className="h-4 w-4" />
                            <span>WhatsApp</span>
                        </a>
                    )}
                    <a
                        href="#booking"
                        className="inline-flex cursor-pointer items-center gap-2 rounded-button border border-primary-foreground px-5 py-3 font-semibold transition hover:bg-primary-foreground hover:text-primary"
                    >
                        <CalendarCheck className="h-4 w-4" />
                        <span>Book Now</span>
                    </a>
                </div>
            </Container>
        </section>
    );
}
