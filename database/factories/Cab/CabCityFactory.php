<?php

namespace Database\Factories\Cab;

use App\Models\Cab\CabCity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CabCity>
 */
class CabCityFactory extends Factory
{
    protected $model = CabCity::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->city();

        return [
            'name' => $name,
            'slug' => str($name)->slug()->append('-'.fake()->unique()->numberBetween(1, 99999))->toString(),
            'sort_order' => 0,
            'is_active' => 1,
        ];
    }
}
