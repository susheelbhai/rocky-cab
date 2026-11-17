<?php

use App\Models\Auth\Admin;

test('blog admin index page renders without errors', function () {
    $admin = Admin::factory()->create();
    $this->actingAs($admin, 'admin');

    $response = $this->get(route('admin.blog.index'));
    $response->assertOk();
})->group('inertia');
