<?php

namespace Database\Factories\Pricing;

use App\Models\Pricing\PricingOrder;
use App\Models\Pricing\PricingPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PricingOrder>
 */
class PricingOrderFactory extends Factory
{
    protected $model = PricingOrder::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pricing_plan_id' => PricingPlan::factory(),
            'plan_title' => fake()->sentence(3),
            'sub_category_title' => fake()->words(2, true),
            'category_title' => fake()->words(2, true),
            'price' => fake()->numberBetween(5000, 20000),
            'price_suffix' => '/ month',
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->numerify('##########'),
            'company' => fake()->company(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'pin_code' => fake()->postcode(),
            'notes' => fake()->sentence(),
            'status' => 'pending',
        ];
    }
}
