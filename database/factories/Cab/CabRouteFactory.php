<?php

namespace Database\Factories\Cab;

use App\Models\Cab\CabCity;
use App\Models\Cab\CabRoute;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CabRoute>
 */
class CabRouteFactory extends Factory
{
    protected $model = CabRoute::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pickup_city_id' => CabCity::factory(),
            'drop_city_id' => CabCity::factory(),
            'slug' => fake()->unique()->slug(3),
            'distance_km' => fake()->numberBetween(20, 600),
            'duration_minutes' => fake()->numberBetween(30, 600),
            'starting_fare' => fake()->numberBetween(500, 15000),
            'description' => fake()->paragraph(),
            'travel_tips' => fake()->sentence(),
            'is_featured' => 0,
            'sort_order' => 0,
            'is_active' => 1,
        ];
    }
}
