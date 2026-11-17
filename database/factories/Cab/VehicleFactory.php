<?php

namespace Database\Factories\Cab;

use App\Enums\Cab\VehicleCategory;
use App\Models\Cab\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'slug' => fake()->unique()->slug(2),
            'category' => fake()->randomElement(VehicleCategory::cases())->value,
            'seats' => fake()->numberBetween(4, 12),
            'luggage_capacity' => fake()->numberBetween(1, 6),
            'has_ac' => 1,
            'rate_per_km' => fake()->numberBetween(9, 30),
            'features' => ['Music System', 'Charging Point'],
            'inclusions' => ['Driver allowance', 'Fuel'],
            'exclusions' => ['Tolls', 'Parking'],
            'description' => fake()->paragraph(),
            'is_featured' => 0,
            'sort_order' => 0,
            'is_active' => 1,
        ];
    }
}
