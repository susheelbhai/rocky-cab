<?php

namespace Database\Seeders\Production\Blog;

use App\Models\Blog\Blog;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        Blog::insert($blogs);
    }
}
