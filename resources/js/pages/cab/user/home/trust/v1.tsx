// Cab home / trust — v1: grid of trust points (title + description).
import { Container } from '@/components/ui/layout/container';
import TrustCard from './components/TrustCard';
import type { TrustPoint } from './components/types';

export default function TrustV1({ data }: { data: TrustPoint[] }) {
    return (
        <section className="py-12">
            <Container>
                <h2 className="mb-6 text-2xl font-semibold text-foreground">Why Choose Us</h2>
                <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    {data.map((point) => (
                        <TrustCard key={point.title} point={point} />
                    ))}
                </div>
            </Container>
        </section>
    );
}
