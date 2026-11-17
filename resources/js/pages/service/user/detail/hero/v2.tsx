// Service Detail Hero v2 — Minimal centered on muted background
import { Container } from '@/components/ui/layout/container';
import { type ServiceDetailData } from '../components/types';

interface Props {
    service: ServiceDetailData;
}

export default function HeroV2({ service }: Props) {
    return (
        <section className="border-b border-border bg-muted/30 py-16 md:py-24">
            <Container className="px-6 md:px-4">
                <div className="mx-auto max-w-3xl text-center">
                    <span className="mb-4 inline-block text-xs font-bold uppercase tracking-widest text-primary">
                        Service
                    </span>
                    <h1 className="text-3xl font-black leading-tight tracking-tight md:text-5xl lg:text-6xl">
                        {service.title}
                    </h1>
                    <p className="mt-4 text-lg text-muted-foreground">{service.short_description}</p>
                    {service.display_img && (
                        <div className="mt-10 overflow-hidden rounded-div shadow-lg ring-1 ring-border">
                            <img src={service.display_img} alt={service.title} className="h-64 w-full object-cover md:h-96" />
                        </div>
                    )}
                </div>
            </Container>
        </section>
    );
}
