<?php

use App\Models\Auth\Admin;

test('service admin index page renders without errors', function () {
    $admin = Admin::factory()->create();
    $this->actingAs($admin, 'admin');

    $response = $this->get(route('admin.service.index'));
    $response->assertOk();
})->group('inertia');
