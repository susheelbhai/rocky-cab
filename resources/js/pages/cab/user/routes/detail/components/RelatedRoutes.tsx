import { type RouteCardData } from '../../index/types';

export default function RelatedRoutes({ routes }: { routes: RouteCardData[] }) {
    if (routes.length === 0) {
        return null;
    }

    return (
        <div className="mt-10">
            <h2 className="text-xl font-bold">Related Routes</h2>
            <div className="mt-4 grid gap-4 sm:grid-cols-2">
                {routes.map((related) => (
                    <a
                        key={related.id}
                        href={related.url}
                        className="block cursor-pointer rounded-div border border-border bg-card p-4 text-card-foreground hover:border-primary/40"
                    >
                        <div className="font-semibold">{related.title}</div>
                        <div className="mt-1 text-sm text-muted-foreground">
                            {related.distance_label} · from {related.starting_fare_formatted}
                        </div>
                    </a>
                ))}
            </div>
        </div>
    );
}
