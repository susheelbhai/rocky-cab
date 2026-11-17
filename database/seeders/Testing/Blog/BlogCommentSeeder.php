<?php

namespace Database\Seeders\Testing\Blog;

use App\Models\Blog\BlogComment;
use Illuminate\Database\Seeder;

class BlogCommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        BlogComment::insert($blog_comments);
    }
}
