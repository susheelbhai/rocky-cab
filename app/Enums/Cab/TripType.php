<?php

namespace App\Enums\Cab;

enum TripType: string
{
    case Outstation = 'outstation';
    case AirportTransfer = 'airport_transfer';
    case OneWayDrop = 'one_way_drop';
    case RoundTrip = 'round_trip';
    case EventHire = 'event_hire';

    public function label(): string
    {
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
