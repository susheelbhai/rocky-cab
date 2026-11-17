// Fleet index hero v1 — simple heading band
import { Container } from '@/components/ui/layout/container';

export default function HeroV1() {
    return (
        <section className="border-b border-border bg-muted">
            <Container className="py-12 md:py-16">
                <span className="text-xs font-bold uppercase tracking-widest text-primary">Our Fleet</span>
                <h1 className="mt-2 text-3xl font-black tracking-tight text-foreground md:text-5xl">Choose Your Ride</h1>
            </Container>
        </section>
    );
}
