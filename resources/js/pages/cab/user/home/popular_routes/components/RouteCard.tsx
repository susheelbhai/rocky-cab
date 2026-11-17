import { Link } from '@inertiajs/react';
import type { PopularRoute } from './types';

export default function RouteCard({ item }: { item: PopularRoute }) {
    return (
        <Link
            href={route('cab.routes.show', item.slug)}
            className="block cursor-pointer rounded-div border border-border bg-card p-5 text-card-foreground transition-colors hover:border-primary"
        >
            <h3 className="text-lg font-semibold text-foreground">{item.title}</h3>
            <div className="mt-2 flex gap-3 text-sm text-muted-foreground">
                {item.distance_label && <span>{item.distance_label}</span>}
                {item.duration_label && <span>{item.duration_label}</span>}
            </div>
            {item.starting_fare_formatted && (
                <div className="mt-4 text-sm text-muted-foreground">
                    Starting from <span className="text-lg font-semibold text-primary">{item.starting_fare_formatted}</span>
                </div>
            )}
        </Link>
    );
}
