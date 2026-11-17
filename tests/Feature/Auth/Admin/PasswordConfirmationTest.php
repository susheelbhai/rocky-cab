<?php

use App\Models\Auth\Admin;
use Inertia\Testing\AssertableInertia as Assert;

test('admin confirm password screen can be rendered', function () {
    $admin = Admin::factory()->create();

    $response = $this->actingAs($admin, 'admin')
        ->get(route('admin.password.confirm'));

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('auth/admin/confirm-password')
    );
});

test('admin password confirmation requires authentication', function () {
    $this->get(route('admin.password.confirm'))
        ->assertRedirect(route('admin.login'));
});

test('admin confirm password blade screen matches inertia copy', function () {
    config(['app.render_type' => 'blade']);

    $admin = Admin::factory()->create();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.password.confirm'))
        ->assertOk()
        ->assertSee('Confirm your password')
        ->assertSee(route('admin.password.confirm'), false)
        ->assertDontSee('x-input-label', false);
});
