<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\Marquee;
use Illuminate\Database\Seeder;

class MarqueeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        Marquee::insert($marquees);
    }
}
