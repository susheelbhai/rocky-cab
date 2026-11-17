<?php

namespace Database\Seeders\Production\Auth;

use App\Models\Auth\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        Partner::insert($partners);
    }
}
