// Cab Routes Hero v1 — simple heading band
import { Container } from '@/components/ui/layout/container';

export default function HeroV1() {
    return (
        <section className="bg-secondary py-14 text-secondary-foreground">
            <Container>
                <span className="text-xs font-bold tracking-widest text-primary uppercase">Outstation Cabs</span>
                <h1 className="mt-2 text-4xl font-black tracking-tight md:text-5xl">Cab Routes</h1>
            </Container>
        </section>
    );
}
