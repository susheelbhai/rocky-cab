// Service Detail Hero v3 — Split layout (image left, text right)
import { Container } from '@/components/ui/layout/container';
import { type ServiceDetailData } from '../components/types';

interface Props {
    service: ServiceDetailData;
}

export default function HeroV3({ service }: Props) {
    return (
        <section className="py-12 md:py-20">
            <Container className="px-6 md:px-4">
                <div className="grid items-center gap-8 md:grid-cols-2">
                    {service.display_img && (
                        <div className="overflow-hidden rounded-div shadow-xl ring-1 ring-border">
                            <img src={service.display_img} alt={service.title} className="h-64 w-full object-cover md:h-96" />
                        </div>
                    )}
                    <div>
                        <span className="mb-3 inline-block rounded-full bg-primary/10 px-4 py-1 text-xs font-bold uppercase tracking-widest text-primary">
                            Service
                        </span>
                        <h1 className="text-3xl font-black leading-tight tracking-tight md:text-4xl lg:text-5xl">
                            {service.title}
                        </h1>
                        <p className="mt-4 text-lg text-muted-foreground">{service.short_description}</p>
                    </div>
                </div>
            </Container>
        </section>
    );
}
