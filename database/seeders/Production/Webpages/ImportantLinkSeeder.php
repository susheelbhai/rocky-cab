<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\ImportantLink;
use Illuminate\Database\Seeder;

class ImportantLinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        include __DIR__.'/../data/data.php';
        ImportantLink::insert($important_links);
    }
}
