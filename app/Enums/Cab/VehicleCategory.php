<?php

namespace App\Enums\Cab;

enum VehicleCategory: string
{
    case Hatchback = 'hatchback';
    case Sedan = 'sedan';
    case Suv = 'suv';
    case TempoTraveller = 'tempo_traveller';

    public function label(): string
    {
        if ($this === self::Suv) {
            return 'SUV';
        }

        return ucwords(str_replace('_', ' ', $this->value));
    }

    /**
     * @return array<int, array{label: string, value: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $case): array => ['label' => $case->label(), 'value' => $case->value],
            self::cases(),
        );
    }
}
