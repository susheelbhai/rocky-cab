<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galleries = [];
        include __DIR__.'/../data/data.php';
        Gallery::insert($galleries);
    }
}
