<?php

use App\Models\Auth\Admin;
use App\Models\Blog\Blog;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->admin = Admin::factory()->create();
});

test('admin blog index page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.blog.index'))
        ->assertOk();
});

test('admin blog create page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.blog.create'))
        ->assertOk();
});

test('admin blog show page renders successfully', function () {
    $blog = Blog::unguarded(fn () => Blog::create([
        'title' => 'Test Blog',
        'slug' => 'test-blog',
        'long_description1' => 'Content',
        'is_active' => true,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.blog.show', $blog))
        ->assertOk();
});

test('admin blog edit page renders successfully', function () {
    $blog = Blog::unguarded(fn () => Blog::create([
        'title' => 'Test Blog',
        'slug' => 'test-blog-edit',
        'long_description1' => 'Content',
        'is_active' => true,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.blog.edit', $blog))
        ->assertOk();
});

test('admin blog pages expose controller breadcrumbs', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.blog.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('blog/admin/index')
            ->where('breadcrumbs', [
                ['title' => 'Blog'],
            ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.blog.create'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('blog/admin/create')
            ->where('breadcrumbs', [
                ['title' => 'Blog', 'href' => route('admin.blog.index')],
                ['title' => 'Create'],
            ]));
});

test('admin blog blade pages share controller breadcrumbs', function () {
    config(['app.render_type' => 'blade']);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.blog.index'))
        ->assertOk()
        ->assertSee('aria-label="breadcrumb"', false)
        ->assertSee('Blog');
});
