<?php

namespace Database\Seeders\Production\Blog;

use App\Models\Blog\BlogView;
use Illuminate\Database\Seeder;

class BlogViewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        BlogView::insert($blog_views);
    }
}
