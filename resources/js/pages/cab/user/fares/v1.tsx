// v1 — per-km rate table, then one fare card per featured route (vehicle rows + disclaimer), then a booking CTA.
import { Link, usePage } from '@inertiajs/react';
import { Container } from '@/components/ui/layout/container';
import AppLayout from '@/layouts/user/app-layout';

interface PerKmRate {
    name: string;
    slug: string;
    category: string;
    seats: number;
    rate_per_km_formatted: string;
}

interface RouteFare {
    vehicle: string;
    vehicle_slug: string;
    category: string;
    amount_formatted: string;
    disclaimer: string;
}

interface RouteFares {
    title: string;
    slug: string;
    distance_label: string;
    fares: RouteFare[];
}

interface PageProps {
    perKmRates: PerKmRate[];
    routeFares: RouteFares[];
    disclaimer: string;
}

const FaresV1 = () => {
    const { perKmRates, routeFares, disclaimer } = usePage().props as unknown as PageProps;

    return (
        <AppLayout title="Cab Fares">
            <Container className="py-12 text-foreground">
                <h1 className="text-3xl font-bold">Cab Fares</h1>

                <section className="mt-8">
                    <h2 className="text-xl font-semibold">Per-kilometre rates</h2>
                    {perKmRates.length === 0 ? (
                        <div className="mt-4 rounded-div border border-border bg-card p-6 text-muted-foreground">
                            Rates are not available yet.
                        </div>
                    ) : (
                        <div className="mt-4 overflow-x-auto rounded-div border border-border bg-card">
                            <table className="w-full text-left text-sm">
                                <thead className="bg-muted text-muted-foreground">
                                    <tr>
                                        <th className="p-3">Vehicle</th>
                                        <th className="p-3">Category</th>
                                        <th className="p-3">Seats</th>
                                        <th className="p-3">Rate per km</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {perKmRates.map((rate) => (
                                        <tr key={rate.slug} className="border-t border-border">
                                            <td className="p-3">
                                                <Link href={route('cab.fleet.show', rate.slug)} className="cursor-pointer text-primary hover:underline">
                                                    {rate.name}
                                                </Link>
                                            </td>
                                            <td className="p-3">{rate.category}</td>
                                            <td className="p-3">{rate.seats}</td>
                                            <td className="p-3 font-medium">{rate.rate_per_km_formatted}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </section>

                <section className="mt-12">
                    <h2 className="text-xl font-semibold">Popular route fares</h2>
                    {routeFares.length === 0 ? (
                        <div className="mt-4 rounded-div border border-border bg-card p-6 text-muted-foreground">
                            Route fares are not available yet.
                        </div>
                    ) : (
                        <div className="mt-4 grid gap-6 md:grid-cols-2">
                            {routeFares.map((route_) => (
                                <div key={route_.slug} className="rounded-div border border-border bg-card p-6">
                                    <div className="flex items-start justify-between gap-4">
                                        <Link href={route('cab.routes.show', route_.slug)} className="cursor-pointer text-lg font-semibold text-primary hover:underline">
                                            {route_.title}
                                        </Link>
                                        <span className="text-sm text-muted-foreground">{route_.distance_label}</span>
                                    </div>
                                    {route_.fares.length === 0 ? (
                                        <div className="mt-4 text-sm text-muted-foreground">Fares for this route are not available yet.</div>
                                    ) : (
                                        <ul className="mt-4 divide-y divide-border text-sm">
                                            {route_.fares.map((fare) => (
                                                <li key={fare.vehicle_slug} className="flex items-center justify-between py-2">
                                                    <span>
                                                        {fare.vehicle} <span className="text-muted-foreground">({fare.category})</span>
                                                    </span>
                                                    <span className="font-medium">{fare.amount_formatted}</span>
                                                </li>
                                            ))}
                                        </ul>
                                    )}
                                    {route_.fares[0]?.disclaimer && (
                                        <div className="mt-3 text-xs text-muted-foreground">{route_.fares[0].disclaimer}</div>
                                    )}
                                </div>
                            ))}
                        </div>
                    )}
                </section>

                {disclaimer && <div className="mt-8 text-sm text-muted-foreground">{disclaimer}</div>}

                <div className="mt-10 text-center">
                    <a
                        href={route('home') + '#booking'}
                        className="inline-flex cursor-pointer items-center justify-center rounded-button bg-primary px-6 py-3 font-medium text-primary-foreground hover:bg-primary/90"
                    >
                        Request a booking
                    </a>
                </div>
            </Container>
        </AppLayout>
    );
};

export default FaresV1;
