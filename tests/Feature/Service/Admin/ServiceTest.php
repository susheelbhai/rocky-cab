<?php

use App\Models\Auth\Admin;
use App\Models\Service\Service;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->admin = Admin::unguarded(function () {
        return Admin::create([
            'name' => 'Admin User',
            'email' => 'admin.service@example.com',
            'password' => 'password',
        ]);
    });
});

test('admin can view service pages', function () {
    $service = Service::unguarded(function () {
        return Service::create([
            'title' => 'Service One',
            'slug' => 'service-one',
            'long_description1' => 'Content',
            'is_active' => true,
        ]);
    });

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.service.index'))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.service.create'))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.service.show', $service->id))
        ->assertOk();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.service.edit', $service->id))
        ->assertOk();
});

test('admin can create a service', function () {
    $payload = [
        'title' => 'New Service',
        'long_description1' => 'Long content',
        'is_active' => 1,
    ];

    $response = $this->actingAs($this->admin, 'admin')
        ->post(route('admin.service.store'), $payload);

    $response->assertRedirect(route('admin.service.index'));

    $this->assertDatabaseHas('services', [
        'title' => 'New Service',
        'slug' => Str::slug('New Service'),
    ]);
});

test('admin can update a service', function () {
    $service = Service::unguarded(function () {
        return Service::create([
            'title' => 'Old Service',
            'slug' => 'old-service',
            'long_description1' => 'Old content',
            'is_active' => true,
        ]);
    });

    $payload = [
        'title' => 'Updated Service',
        'long_description1' => 'Updated content',
        'is_active' => 1,
    ];

    $response = $this->actingAs($this->admin, 'admin')
        ->put(route('admin.service.update', $service->id), $payload);

    $response->assertRedirect(route('admin.service.index'));

    $this->assertDatabaseHas('services', [
        'id' => $service->id,
        'title' => 'Updated Service',
    ]);
});

test('blade create form uses display_img like the tsx form', function () {
    config(['app.render_type' => 'blade']);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.service.create'))
        ->assertOk()
        ->assertSee('name="title"', false)
        ->assertSee('name="author"', false)
        ->assertSee('name="tags"', false)
        ->assertSee('name="short_description"', false)
        ->assertSee('name="category"', false)
        ->assertSee('name="display_img"', false)
        ->assertSee('name="sort_order"', false)
        ->assertSee('name="is_active"', false)
        ->assertDontSee('name="image"', false);
});

test('blade edit form uses display_img like the tsx form', function () {
    config(['app.render_type' => 'blade']);

    $service = Service::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.service.edit', $service->id))
        ->assertOk()
        ->assertSee('name="display_img"', false)
        ->assertSee('name="author"', false)
        ->assertDontSee('name="image"', false);
});

test('admin can create a service with a display image', function () {
    Storage::fake('external_media');

    $file = UploadedFile::fake()->image('service.jpg');

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.service.store'), [
            'title' => 'Imaged Service',
            'long_description1' => 'Long content',
            'is_active' => 1,
            'display_img' => $file,
        ])
        ->assertRedirect(route('admin.service.index'));

    $service = Service::query()->where('title', 'Imaged Service')->first();

    expect($service)->not->toBeNull()
        ->and($service->getFirstMedia('display_img'))->not->toBeNull();
});

test('admin can update a service display image', function () {
    Storage::fake('external_media');

    $service = Service::factory()->create();
    $file = UploadedFile::fake()->image('updated.jpg');

    $this->actingAs($this->admin, 'admin')
        ->patch(route('admin.service.update', $service->id), [
            'title' => $service->title,
            'long_description1' => $service->long_description1,
            'is_active' => 1,
            'display_img' => $file,
        ])
        ->assertRedirect(route('admin.service.index'));

    expect($service->fresh()->getFirstMedia('display_img'))->not->toBeNull();
});
