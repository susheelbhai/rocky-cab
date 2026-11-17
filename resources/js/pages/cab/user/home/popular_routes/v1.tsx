// Cab home / popular_routes — v1: responsive grid of featured route cards linking to route detail.
import { Container } from '@/components/ui/layout/container';
import RouteCard from './components/RouteCard';
import type { PopularRoute } from './components/types';

export default function PopularRoutesV1({ data }: { data: PopularRoute[] }) {
    return (
        <section className="py-12">
            <Container>
                <h2 className="mb-6 text-2xl font-semibold text-foreground">Popular Routes</h2>
                <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    {data.map((item) => (
                        <RouteCard key={item.id} item={item} />
                    ))}
                </div>
            </Container>
        </section>
    );
}
