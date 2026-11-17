<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        include __DIR__.'/../data/data.php';
        Testimonial::insert($testimonials);
    }
}
