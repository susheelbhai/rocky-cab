<?php

namespace Database\Seeders\Testing\Webpages;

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
