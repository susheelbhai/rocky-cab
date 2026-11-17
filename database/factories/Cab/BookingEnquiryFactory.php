<?php

namespace Database\Factories\Cab;

use App\Enums\Cab\EnquiryStatus;
use App\Enums\Cab\TripType;
use App\Models\Cab\BookingEnquiry;
use App\Models\Cab\CabCity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookingEnquiry>
 */
class BookingEnquiryFactory extends Factory
{
    protected $model = BookingEnquiry::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => (string) fake()->numberBetween(6, 9).fake()->numerify('#########'),
            'pickup_city_id' => CabCity::factory(),
            'drop_city_id' => CabCity::factory(),
            'cab_route_id' => null,
            'vehicle_id' => null,
            'trip_type' => fake()->randomElement(TripType::cases())->value,
            'travel_date' => now()->addDays(fake()->numberBetween(1, 30))->toDateString(),
            'travel_time' => fake()->time('H:i'),
            'message' => fake()->sentence(),
            'status' => EnquiryStatus::New->value,
        ];
    }
}
