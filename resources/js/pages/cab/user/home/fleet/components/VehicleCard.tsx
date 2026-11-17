import { Link } from '@inertiajs/react';
import type { FleetVehicle } from './types';

export default function VehicleCard({ vehicle }: { vehicle: FleetVehicle }) {
    return (
        <Link
            href={route('cab.fleet.show', vehicle.slug)}
            className="block cursor-pointer overflow-hidden rounded-div border border-border bg-card text-card-foreground transition-colors hover:border-primary"
        >
            <img src={vehicle.display_img} alt={vehicle.name} className="aspect-video w-full object-cover" />
            <div className="p-5">
                <h3 className="text-lg font-semibold text-foreground">{vehicle.name}</h3>
                <div className="mt-1 flex gap-3 text-sm text-muted-foreground">
                    {vehicle.category && <span>{vehicle.category}</span>}
                    {vehicle.seats !== null && <span>{vehicle.seats} seats</span>}
                </div>
                {vehicle.rate_per_km_formatted && (
                    <div className="mt-3 text-sm text-muted-foreground">
                        <span className="text-lg font-semibold text-primary">{vehicle.rate_per_km_formatted}</span> / km
                    </div>
                )}
            </div>
        </Link>
    );
}
