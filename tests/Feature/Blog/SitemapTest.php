<?php

use App\Models\Blog\Blog;

it('includes blog entries in sitemap', function () {
    $blog = Blog::unguarded(fn () => Blog::create([
        'title' => 'Hello',
        'slug' => 'hello-world',
        'is_active' => true,
    ]));

    $response = $this->get('/sitemap.xml');

    $response->assertSuccessful();
    expect($response->getContent())
        ->toContain(route('blog.show', $blog->slug));
});
