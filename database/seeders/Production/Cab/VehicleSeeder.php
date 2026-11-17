<?php

namespace Database\Seeders\Production\Cab;

use App\Models\Cab\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        Vehicle::insert($cab_vehicles);
    }
}
