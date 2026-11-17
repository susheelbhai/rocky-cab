<?php

namespace Database\Seeders\Production\Pricing;

use App\Models\Pricing\PricingOrder;
use Illuminate\Database\Seeder;

class PricingOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        PricingOrder::insert($pricing_orders);
    }
}
