<?php

use App\Models\Auth\Admin;
use Illuminate\Support\Facades\Gate;

test('telescope stays disabled in the test environment', function () {
    expect(config('telescope.enabled'))->toBeFalsy();
});

test('debugbar stays disabled in the test environment', function () {
    expect(config('debugbar.enabled'))->toBeFalsy();
});

test('horizon stays disabled in the test environment', function () {
    expect(config('observability.horizon_enabled'))->toBeFalse();
});

test('telescope dashboard is unavailable when disabled', function () {
    $this->get('/telescope')->assertNotFound();
});

test('horizon dashboard is forbidden to guests', function () {
    $this->get('/horizon')->assertForbidden();
});

test('horizon dashboard is forbidden to guests even when enabled on redis', function () {
    config([
        'observability.horizon_enabled' => true,
        'queue.default' => 'redis',
    ]);

    $this->get('/horizon')->assertForbidden();
});

test('viewTelescope gate allows admins', function () {
    $admin = Admin::factory()->create();

    expect(Gate::forUser($admin)->check('viewTelescope'))->toBeTrue();
});

test('viewHorizon gate allows admin@example.com', function () {
    $admin = Admin::factory()->create([
        'email' => 'admin@example.com',
    ]);

    expect(Gate::forUser($admin)->check('viewHorizon'))->toBeTrue();
});

test('viewHorizon gate denies other admins', function () {
    $admin = Admin::factory()->create([
        'email' => 'other@example.com',
    ]);

    expect(Gate::forUser($admin)->check('viewHorizon'))->toBeFalse();
});

test('horizon dashboard is forbidden for admin@example.com when disabled', function () {
    $admin = Admin::factory()->create([
        'email' => 'admin@example.com',
    ]);

    $this->actingAs($admin, 'admin')
        ->get('/horizon')
        ->assertForbidden();
});

test('horizon dashboard is not forbidden for admin@example.com when enabled', function () {
    config(['observability.horizon_enabled' => true]);

    $admin = Admin::factory()->create([
        'email' => 'admin@example.com',
    ]);

    $response = $this->actingAs($admin, 'admin')->get('/horizon');

    expect($response->status())->not->toBe(403);
});
