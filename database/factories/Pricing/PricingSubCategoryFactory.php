<?php

namespace Database\Factories\Pricing;

use App\Models\Pricing\PricingCategory;
use App\Models\Pricing\PricingSubCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PricingSubCategory>
 */
class PricingSubCategoryFactory extends Factory
{
    protected $model = PricingSubCategory::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(2, true);

        return [
            'pricing_category_id' => PricingCategory::factory(),
            'title' => Str::title($title),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 100000),
            'short_description' => fake()->sentence(),
            'is_default' => 0,
            'sort_order' => 0,
            'is_active' => 1,
        ];
    }
}
