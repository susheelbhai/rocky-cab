<?php

namespace Database\Factories\Pricing;

use App\Models\Pricing\PricingCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PricingCategory>
 */
class PricingCategoryFactory extends Factory
{
    protected $model = PricingCategory::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(2, true);

        return [
            'title' => Str::title($title),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 100000),
            'sort_order' => 0,
            'is_active' => 1,
        ];
    }
}
