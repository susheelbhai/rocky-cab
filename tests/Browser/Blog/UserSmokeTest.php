<?php

use App\Models\Blog\Blog;
use Laravel\Dusk\Browser;

test('blog public index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/blogs');
    });
});

test('blog public show has no JS errors', function () {
    $blog = Blog::factory()->create(['is_active' => 1]);
    $this->browse(function (Browser $browser) use ($blog) {
        visitAndAssertNoJsErrors($browser, "/blog/{$blog->slug}");
    });
});
