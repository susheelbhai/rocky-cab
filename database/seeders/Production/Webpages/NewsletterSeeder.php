<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\Newsletter;
use Illuminate\Database\Seeder;

class NewsletterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        Newsletter::insert($newsletters);
    }
}
