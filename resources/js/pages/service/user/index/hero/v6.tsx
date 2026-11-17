// Service Hero v6 — Primary background centered
import { Container } from '@/components/ui/layout/container';

export default function HeroV6() {
    return (
        <section className="bg-primary py-16 text-primary-foreground md:py-24">
            <Container className="px-6 md:px-4">
                <div className="mx-auto max-w-3xl text-center">
                    <span className="text-xs font-bold uppercase tracking-widest text-primary-foreground/60">What We Offer</span>
                    <h1 className="mt-3 text-4xl font-black tracking-tight md:text-6xl">Services We Provide</h1>
                    <p className="mt-4 text-base text-primary-foreground/70 md:text-lg">
                        Click any service below to learn more about how we can help.
                    </p>
                </div>
            </Container>
        </section>
    );
}
