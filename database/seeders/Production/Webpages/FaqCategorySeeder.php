<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\FaqCategory;
use Illuminate\Database\Seeder;

class FaqCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        FaqCategory::insert($faq_categories);
    }
}
