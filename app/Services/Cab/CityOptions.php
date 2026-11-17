<?php

namespace App\Services\Cab;

use App\Models\Cab\CabCity;
use App\Support\InputSelectSource;

class CityOptions
{
    /**
     * @param  array{label: string, value: string}|null  $selectedOption
     * @return array<string, mixed>
     */
    public function selectSource(string $value = '', ?array $selectedOption = null): array
    {
        if ($value !== '' && $selectedOption === null) {
            $city = CabCity::query()->select(['id', 'name'])->find((int) $value);
            if ($city) {
                $selectedOption = ['value' => (string) $city->id, 'label' => $city->name];
            }
        }

        return InputSelectSource::make(
            useAsync: InputSelectSource::exceedsThreshold(CabCity::query()->whereIsActive(1)),
            options: fn () => CabCity::query()
                ->whereIsActive(1)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['id', 'name'])
                ->map(fn (CabCity $city): array => ['value' => (string) $city->id, 'label' => $city->name])
                ->values(),
            searchUrl: InputSelectSource::searchUrl('cab.async-search.cities'),
            value: $value,
            selectedOption: $selectedOption,
        );
    }
}
