<?php

namespace Database\Seeders\Production\Pricing;

use App\Models\Pricing\PricingCategory;
use Illuminate\Database\Seeder;

class PricingCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        PricingCategory::insert($pricing_categories);
    }
}
