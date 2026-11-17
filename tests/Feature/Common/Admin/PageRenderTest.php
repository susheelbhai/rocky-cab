<?php

use App\Models\Auth\Admin;
use App\Models\Auth\User;

beforeEach(function () {
    $this->admin = Admin::factory()->create();
});

// Users
test('admin user index page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.user.index'))
        ->assertOk();
});

test('admin user create page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.user.create'))
        ->assertOk();
});

test('admin user show page renders successfully', function () {
    $user = User::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.user.show', $user))
        ->assertOk();
});

test('admin user edit page renders successfully', function () {
    $user = User::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.user.edit', $user))
        ->assertOk();
});

// Notifications
test('admin notification index page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.notification.index'))
        ->assertOk();
});
