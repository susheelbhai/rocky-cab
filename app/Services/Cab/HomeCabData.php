<?php

namespace App\Services\Cab;

use App\Enums\Cab\TripType;
use App\Models\Cab\CabRoute;
use App\Models\Cab\Vehicle;

class HomeCabData
{
    public function __construct(
        private CityOptions $cityOptions,
        private VehicleOptions $vehicleOptions,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function build(): array
    {
        $data = [
            'booking' => [
                'citySource' => $this->cityOptions->selectSource(),
                'vehicleSource' => $this->vehicleOptions->selectSource(),
                'tripTypeOptions' => TripType::options(),
            ],
        ];

        $popularRoutes = $this->popularRoutes();
        if ($popularRoutes !== []) {
            $data['popular_routes'] = $popularRoutes;
        }

        $fleet = $this->fleet();
        if ($fleet !== []) {
            $data['fleet'] = $fleet;
        }

        $trustPoints = array_values((array) config('app.cab_trust_points', []));
        if ($trustPoints !== []) {
            $data['trust'] = $trustPoints;
        }

        $steps = array_values((array) config('app.cab_how_it_works', []));
        if ($steps !== []) {
            $data['how_it_works'] = $steps;
        }

        $cta = (array) config('app.cab_home_cta', []);
        if (! empty($cta['heading'])) {
            $data['cta'] = $cta;
        }

        return $data;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function popularRoutes(): array
    {
        return CabRoute::query()
            ->whereIsActive(1)
            ->where('is_featured', 1)
            ->with(['pickupCity', 'dropCity'])
            ->orderBy('sort_order')
            ->latest('id')
            ->limit(6)
            ->get()
            ->map(fn (CabRoute $route): array => [
                'id' => $route->id,
                'slug' => $route->slug,
                'title' => $route->title,
                'distance_label' => $route->distance_label,
                'duration_label' => $route->duration_label,
                'starting_fare_formatted' => $route->starting_fare_formatted,
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function fleet(): array
    {
        return Vehicle::query()
            ->whereIsActive(1)
            ->where('is_featured', 1)
            ->orderBy('sort_order')
            ->latest('id')
            ->limit(6)
            ->get()
            ->map(fn (Vehicle $vehicle): array => [
                'id' => $vehicle->id,
                'slug' => $vehicle->slug,
                'name' => $vehicle->name,
                'category' => $vehicle->category_label,
                'seats' => $vehicle->seats,
                'display_img' => $vehicle->display_img,
                'rate_per_km_formatted' => $vehicle->rate_per_km_formatted,
            ])
            ->all();
    }
}
