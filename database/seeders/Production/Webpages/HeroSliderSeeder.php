<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\HeroSlider;
use Illuminate\Database\Seeder;

class HeroSliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        HeroSlider::insert($hero_sliders);
    }
}
