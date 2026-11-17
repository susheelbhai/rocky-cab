// Home / services — v1: centered heading + 3-column service cards linking to the service detail page.
import { Link } from '@inertiajs/react';
import { Container } from '@/components/ui/layout/container';
import type { ServiceData } from '../types';

export default function ServicesSection({ data, subtitle }: { data: ServiceData[]; subtitle?: string }) {
    if (!data || data.length === 0) {
        return null;
    }

    return (
        <section id="services" className="bg-background py-16 md:py-24">
            <Container className="px-4">
                <div className="mb-12 text-center">
                    <span className="text-sm font-semibold tracking-wider text-primary uppercase">What We Offer</span>
                    <h2 className="mt-2 text-3xl font-bold md:text-4xl lg:text-5xl">Our Services</h2>
                    {subtitle && <p className="mx-auto mt-4 max-w-2xl text-muted-foreground">{subtitle}</p>}
                </div>
                <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    {data.map((service) => (
                        <Link
                            key={service.id ?? service.title}
                            href={service.slug ? route('serviceDetail', service.slug) : route('services')}
                            className="group cursor-pointer rounded-div bg-card p-6 shadow-sm ring-1 ring-border transition hover:-translate-y-1 hover:shadow-lg"
                        >
                            {service.display_img && (
                                <div className="mb-4 h-48 overflow-hidden rounded-div">
                                    <img src={service.display_img} alt={service.title} width={640} height={384} loading="lazy" className="h-full w-full object-cover transition group-hover:scale-105" />
                                </div>
                            )}
                            <h3 className="mb-2 text-lg font-semibold text-foreground">{service.title}</h3>
                            {service.short_description && <p className="line-clamp-3 text-sm leading-relaxed text-muted-foreground">{service.short_description}</p>}
                        </Link>
                    ))}
                </div>
            </Container>
        </section>
    );
}
