<?php

use App\Models\Auth\Admin;
use App\Models\Service\Service;

beforeEach(function () {
    $this->admin = Admin::factory()->create();
});

test('admin service index page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.service.index'))
        ->assertOk();
});

test('admin service create page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.service.create'))
        ->assertOk();
});

test('admin service show page renders successfully', function () {
    $service = Service::unguarded(fn () => Service::create([
        'title' => 'Test Service',
        'slug' => 'test-service',
        'short_description' => 'Service description',
        'is_active' => 1,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.service.show', $service))
        ->assertOk();
});

test('admin service edit page renders successfully', function () {
    $service = Service::unguarded(fn () => Service::create([
        'title' => 'Test Service',
        'slug' => 'test-service-edit',
        'short_description' => 'Service description',
        'is_active' => 1,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.service.edit', $service))
        ->assertOk();
});
