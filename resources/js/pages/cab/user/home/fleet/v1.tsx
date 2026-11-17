// Cab home / fleet — v1: responsive grid of featured vehicle cards linking to vehicle detail.
import { Container } from '@/components/ui/layout/container';
import VehicleCard from './components/VehicleCard';
import type { FleetVehicle } from './components/types';

export default function FleetV1({ data }: { data: FleetVehicle[] }) {
    return (
        <section className="bg-background2 py-12">
            <Container>
                <h2 className="mb-6 text-2xl font-semibold text-foreground">Our Fleet</h2>
                <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    {data.map((vehicle) => (
                        <VehicleCard key={vehicle.id} vehicle={vehicle} />
                    ))}
                </div>
            </Container>
        </section>
    );
}
