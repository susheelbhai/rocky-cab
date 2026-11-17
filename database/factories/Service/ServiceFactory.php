<?php

namespace Database\Factories\Service;

use App\Models\Service\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    protected $model = Service::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'slug' => fake()->unique()->slug(),
            'category' => fake()->word(),
            'tags' => fake()->word(),
            'short_description' => fake()->paragraph(),
            'long_description1' => fake()->paragraph(),
            'sort_order' => 0,
            'is_active' => 1,
        ];
    }
}
