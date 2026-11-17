<?php

namespace App\Services\Cab;

use App\Models\Cab\Vehicle;
use App\Support\InputSelectSource;

class VehicleOptions
{
    /**
     * @param  array{label: string, value: string}|null  $selectedOption
     * @return array<string, mixed>
     */
    public function selectSource(string $value = '', ?array $selectedOption = null): array
    {
        if ($value !== '' && $selectedOption === null) {
            $vehicle = Vehicle::query()->select(['id', 'name'])->find((int) $value);
            if ($vehicle) {
                $selectedOption = ['value' => (string) $vehicle->id, 'label' => $vehicle->name];
            }
        }

        return InputSelectSource::make(
            useAsync: InputSelectSource::exceedsThreshold(Vehicle::query()->whereIsActive(1)),
            options: fn () => Vehicle::query()
                ->whereIsActive(1)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['id', 'name'])
                ->map(fn (Vehicle $vehicle): array => ['value' => (string) $vehicle->id, 'label' => $vehicle->name])
                ->values(),
            searchUrl: InputSelectSource::searchUrl('cab.async-search.vehicles'),
            value: $value,
            selectedOption: $selectedOption,
        );
    }
}
