<?php

namespace Database\Seeders\Production\Pricing;

use App\Models\Pricing\PricingSubCategory;
use Illuminate\Database\Seeder;

class PricingSubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        PricingSubCategory::insert($pricing_sub_categories);
    }
}
