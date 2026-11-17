<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        Faq::insert($faqs);
    }
}
