<?php

use App\Models\Auth\Admin;
use App\Models\Blog\Blog;
use Laravel\Dusk\Browser;

beforeEach(function () {
    $this->admin = Admin::first() ?? Admin::factory()->create();
});

test('admin blog index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/blog');
    });
});

test('admin blog create has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/blog/create');
    });
});

test('admin blog show has no JS errors', function () {
    $blog = Blog::factory()->create();
    $this->browse(function (Browser $browser) use ($blog) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, "/admin/blog/{$blog->id}");
    });
});

test('admin blog edit has no JS errors', function () {
    $blog = Blog::factory()->create();
    $this->browse(function (Browser $browser) use ($blog) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, "/admin/blog/{$blog->id}/edit");
    });
});
