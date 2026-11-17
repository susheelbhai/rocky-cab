<?php

namespace Database\Seeders\Production\Cab;

use App\Models\Cab\CabRoute;
use Illuminate\Database\Seeder;

class CabRouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        CabRoute::insert($cab_routes);
    }
}
