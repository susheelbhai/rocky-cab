<?php

namespace Database\Seeders\Production\Cab;

use App\Models\Cab\FareEstimate;
use Illuminate\Database\Seeder;

class FareEstimateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        FareEstimate::insert($cab_fare_estimates);
    }
}
