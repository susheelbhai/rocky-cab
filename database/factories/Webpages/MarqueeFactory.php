<?php

namespace Database\Factories\Webpages;

use App\Models\Webpages\Marquee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Marquee>
 */
class MarqueeFactory extends Factory
{
    protected $model = Marquee::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'text' => $this->faker->sentence(),
            'url' => $this->faker->optional()->url(),
            'target' => '_self',
            'sort_order' => $this->faker->numberBetween(0, 10),
            'is_active' => 1,
        ];
    }
}
