<?php

namespace Database\Factories\Cab;

use App\Models\Cab\CabRoute;
use App\Models\Cab\FareEstimate;
use App\Models\Cab\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FareEstimate>
 */
class FareEstimateFactory extends Factory
{
    protected $model = FareEstimate::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cab_route_id' => CabRoute::factory(),
            'vehicle_id' => Vehicle::factory(),
            'amount' => fake()->numberBetween(500, 20000),
        ];
    }
}
