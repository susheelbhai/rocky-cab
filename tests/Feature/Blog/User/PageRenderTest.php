<?php

use App\Models\Blog\Blog;

test('blog index page renders successfully', function () {
    $this->get(route('blog.index'))
        ->assertOk();
});

test('blog show page renders successfully', function () {
    $blog = Blog::unguarded(fn () => Blog::create([
        'title' => 'Test Blog',
        'slug' => 'test-blog',
        'long_description1' => 'Content',
        'is_active' => true,
    ]));

    $this->get(route('blog.show', $blog->slug))
        ->assertOk();
});
