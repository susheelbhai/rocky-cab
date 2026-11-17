<?php

namespace App\Services\Cab;

use App\Models\Cab\CabRoute;
use App\Models\Cab\Vehicle;

final class FareTable
{
    /**
     * Fare rows for one route, one per priced active vehicle.
     *
     * @return array<int, array{vehicle: string, vehicle_slug: string, category: string, amount_formatted: string, disclaimer: string}>
     */
    public function forRoute(CabRoute $route): array
    {
        $disclaimer = $this->disclaimer();

        return $route->fareEstimates()
            ->with('vehicle')
            ->get()
            ->filter(fn ($estimate): bool => $estimate->vehicle !== null && $estimate->vehicle->is_active)
            ->sortBy([
                fn ($a, $b): int => $a->vehicle->sort_order <=> $b->vehicle->sort_order,
                fn ($a, $b): int => $b->vehicle->id <=> $a->vehicle->id,
            ])
            ->map(fn ($estimate): array => [
                'vehicle' => $estimate->vehicle->name,
                'vehicle_slug' => $estimate->vehicle->slug,
                'category' => $estimate->vehicle->category_label,
                'amount_formatted' => RupeeFormatter::format((int) $estimate->amount),
                'disclaimer' => $disclaimer,
            ])
            ->values()
            ->all();
    }

    /**
     * Per-kilometre rate for each active vehicle.
     *
     * @return array<int, array{name: string, slug: string, category: string, seats: int, rate_per_km_formatted: string}>
     */
    public function perKmRates(): array
    {
        return Vehicle::query()
            ->whereIsActive(1)
            ->orderBy('sort_order')
            ->latest('id')
            ->get()
            ->map(fn (Vehicle $vehicle): array => [
                'name' => $vehicle->name,
                'slug' => $vehicle->slug,
                'category' => $vehicle->category_label,
                'seats' => (int) $vehicle->seats,
                'rate_per_km_formatted' => $vehicle->rate_per_km_formatted,
            ])
            ->all();
    }

    /**
     * Fare rows for every featured active route.
     *
     * @return array<int, array{title: string, slug: string, distance_label: string, fares: array<int, array<string, string>>}>
     */
    public function featuredRouteFares(): array
    {
        return CabRoute::query()
            ->whereIsActive(1)
            ->where('is_featured', 1)
            ->with(['pickupCity', 'dropCity'])
            ->orderBy('sort_order')
            ->latest('id')
            ->get()
            ->map(fn (CabRoute $route): array => [
                'title' => $route->title,
                'slug' => $route->slug,
                'distance_label' => $route->distance_label,
                'fares' => $this->forRoute($route),
            ])
            ->all();
    }

    private function disclaimer(): string
    {
        return (string) config('app.fare_disclaimer', '');
    }
}
