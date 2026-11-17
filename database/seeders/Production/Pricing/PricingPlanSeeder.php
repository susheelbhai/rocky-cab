<?php

namespace Database\Seeders\Production\Pricing;

use App\Models\Pricing\PricingPlan;
use Illuminate\Database\Seeder;

class PricingPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        PricingPlan::insert($pricing_plans);
    }
}
