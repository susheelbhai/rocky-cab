<?php

use App\Models\Auth\Admin;

beforeEach(function () {
    $this->admin = Admin::factory()->create();
});

test('admin dashboard page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.dashboard'))
        ->assertOk();
});

test('admin profile edit page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.profile.edit'))
        ->assertOk();
});

test('admin appearance settings page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.appearance.edit'))
        ->assertOk();
});

test('admin password edit page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.password.edit'))
        ->assertOk();
});

test('admin trust badges settings page renders successfully', function () {
    skipUnlessNamedRoute('admin.settings.trust-badges');

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.settings.trust-badges'))
        ->assertOk();
});
