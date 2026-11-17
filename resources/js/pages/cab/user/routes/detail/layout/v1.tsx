// Cab Route Detail Layout v1 — summary, description, travel tips and related routes
import { Container } from '@/components/ui/layout/container';
import RelatedRoutes from '../components/RelatedRoutes';
import TravelTips from '../components/TravelTips';
import { type RouteDetailLayoutProps } from '../types';

export default function LayoutV1({ data, relatedRoutes }: RouteDetailLayoutProps) {
    return (
        <section className="py-12 md:py-16">
            <Container>
                <h1 className="text-3xl font-black tracking-tight md:text-5xl">{data.title}</h1>
                <div className="mt-4 flex flex-wrap gap-x-6 gap-y-1 text-muted-foreground">
                    <span>{data.distance_label}</span>
                    <span>{data.duration_label}</span>
                    <span>
                        Starting from <span className="font-semibold text-primary">{data.starting_fare_formatted}</span>
                    </span>
                </div>
                {data.description && <p className="mt-6 text-muted-foreground">{data.description}</p>}
                <TravelTips tips={data.travel_tips} />
                <RelatedRoutes routes={relatedRoutes} />
            </Container>
        </section>
    );
}
