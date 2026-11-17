<?php

use App\Models\Auth\Admin;

test('dashboard admin page renders without errors', function () {
    $admin = Admin::factory()->create();
    $this->actingAs($admin, 'admin');

    $response = $this->get(route('admin.dashboard'));
    $response->assertOk();
})->group('inertia');
