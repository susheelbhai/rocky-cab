<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\PageDpdp;
use Illuminate\Database\Seeder;

class PageDpdpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        PageDpdp::insert($page_dpdp);
    }
}
