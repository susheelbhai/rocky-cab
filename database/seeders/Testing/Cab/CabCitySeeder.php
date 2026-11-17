<?php

namespace Database\Seeders\Testing\Cab;

use App\Models\Cab\CabCity;
use Illuminate\Database\Seeder;

class CabCitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        CabCity::insert($cab_cities);
    }
}
