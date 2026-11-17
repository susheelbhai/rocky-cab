<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        Portfolio::insert($clients);
    }
}
