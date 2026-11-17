// Service Hero v2 — Muted background centered text
import { usePage } from '@inertiajs/react';
import { Container } from '@/components/ui/layout/container';
import { type ServiceIndexPageProps } from '../types';

export default function HeroV2() {
    const { bannerImage } = usePage().props as unknown as ServiceIndexPageProps;

    return (
        <section className="relative overflow-hidden bg-muted/50 py-20 md:py-28">
            <div
                className="absolute inset-0 opacity-5"
                style={bannerImage ? { backgroundImage: `url('${bannerImage}')`, backgroundSize: 'cover', backgroundPosition: 'center' } : undefined}
            />
            <Container className="relative px-6 md:px-4">
                <div className="mx-auto max-w-3xl text-center">
                    <span className="text-sm font-bold uppercase tracking-widest text-primary">Services</span>
                    <h1 className="mt-4 text-4xl font-black tracking-tight md:text-6xl">
                        What We <span className="text-primary">Do</span>
                    </h1>
                    <p className="mt-4 text-lg text-muted-foreground">
                        Each service is crafted with care, designed to deliver real results.
                    </p>
                </div>
            </Container>
        </section>
    );
}
