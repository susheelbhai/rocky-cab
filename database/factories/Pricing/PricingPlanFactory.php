<?php

namespace Database\Factories\Pricing;

use App\Models\Pricing\PricingPlan;
use App\Models\Pricing\PricingSubCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PricingPlan>
 */
class PricingPlanFactory extends Factory
{
    protected $model = PricingPlan::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pricing_sub_category_id' => PricingSubCategory::factory(),
            'title' => Str::title(fake()->word()),
            'description' => fake()->sentence(),
            'old_price' => fake()->numberBetween(10000, 30000),
            'price' => fake()->numberBetween(5000, 20000),
            'price_suffix' => '',
            'features' => [fake()->words(2, true), fake()->words(2, true), fake()->words(2, true)],
            'is_popular' => 0,
            'button_text' => 'Get Started',
            'sort_order' => 0,
            'is_active' => 1,
        ];
    }
}
