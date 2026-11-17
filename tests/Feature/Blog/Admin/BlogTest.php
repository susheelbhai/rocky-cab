<?php

use App\Models\Auth\Admin;
use App\Models\Blog\Blog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->admin = Admin::unguarded(function () {
        return Admin::create([
            'name' => 'Admin User',
            'email' => 'admin.blog@example.com',
            'password' => 'password',
        ]);
    });
});

test('admin can view blog pages', function () {
    $blog = Blog::unguarded(function () {
        return Blog::create([
            'title' => 'Test Blog',
            'slug' => 'test-blog',
            'long_description1' => 'Content',
            'is_active' => true,
        ]);
    });

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.blog.index'))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.blog.create'))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.blog.show', $blog->id))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.blog.edit', $blog->id))
        ->assertOk();
});

test('admin can create a blog', function () {
    $payload = [
        'title' => 'New Blog',
        'long_description1' => 'Long content',
    ];

    $response = $this->actingAs($this->admin, 'admin')
        ->post(route('admin.blog.store'), $payload);

    $response->assertRedirect(route('admin.blog.index'));

    $this->assertDatabaseHas('blogs', [
        'title' => 'New Blog',
        'slug' => Str::slug('New Blog'),
        'long_description1' => 'Long content',
    ]);
});

test('admin can update a blog', function () {
    $blog = Blog::unguarded(function () {
        return Blog::create([
            'title' => 'Old Blog',
            'slug' => 'old-blog',
            'long_description1' => 'Old content',
            'is_active' => true,
        ]);
    });

    $payload = [
        'title' => 'Updated Blog',
        'long_description1' => 'Updated content',
        'is_active' => true,
    ];

    $response = $this->actingAs($this->admin, 'admin')
        ->put(route('admin.blog.update', $blog->id), $payload);

    $response->assertRedirect(route('admin.blog.index'));

    $this->assertDatabaseHas('blogs', [
        'id' => $blog->id,
        'title' => 'Updated Blog',
        'long_description1' => 'Updated content',
    ]);
});

test('blade create form matches tsx field names', function () {
    config(['app.render_type' => 'blade']);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.blog.create'))
        ->assertOk()
        ->assertSee('name="title"', false)
        ->assertSee('name="author"', false)
        ->assertSee('name="tags"', false)
        ->assertSee('name="short_description"', false)
        ->assertSee('name="highlighted_text1"', false)
        ->assertSee('name="highlighted_text2"', false)
        ->assertSee('name="category"', false)
        ->assertSee('name="display_img"', false)
        ->assertSee('name="ad_img"', false)
        ->assertSee('name="ad_url"', false)
        ->assertSee('type="url"', false)
        ->assertSee('name="sort_order"', false)
        ->assertSee('name="is_active"', false);
});

test('blade edit form matches tsx field names', function () {
    config(['app.render_type' => 'blade']);

    $blog = Blog::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.blog.edit', $blog->id))
        ->assertOk()
        ->assertSee('name="display_img"', false)
        ->assertSee('name="ad_img"', false)
        ->assertSee('name="ad_url"', false)
        ->assertSee('type="url"', false)
        ->assertSee('Highlighted Text 1')
        ->assertSee('Long Description 2')
        ->assertSee('Long Description 3');
});

test('admin can create a blog with display and ad images', function () {
    Storage::fake('external_media');

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.blog.store'), [
            'title' => 'Imaged Blog',
            'long_description1' => 'Long content',
            'is_active' => 1,
            'display_img' => UploadedFile::fake()->image('blog.jpg'),
            'ad_img' => UploadedFile::fake()->image('ad.jpg'),
        ])
        ->assertRedirect(route('admin.blog.index'));

    $blog = Blog::query()->where('title', 'Imaged Blog')->first();

    expect($blog)->not->toBeNull()
        ->and($blog->getFirstMedia('display_img'))->not->toBeNull()
        ->and($blog->getFirstMedia('ad_img'))->not->toBeNull();
});

test('admin can update blog display and ad images', function () {
    Storage::fake('external_media');

    $blog = Blog::factory()->create([
        'long_description1' => 'Content',
    ]);

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.blog.update', $blog->id), [
            'title' => $blog->title,
            'long_description1' => $blog->long_description1,
            'is_active' => 1,
            'display_img' => UploadedFile::fake()->image('updated-blog.jpg'),
            'ad_img' => UploadedFile::fake()->image('updated-ad.jpg'),
        ])
        ->assertRedirect(route('admin.blog.index'));

    $blog->refresh();

    expect($blog->getFirstMedia('display_img'))->not->toBeNull()
        ->and($blog->getFirstMedia('ad_img'))->not->toBeNull();
});
