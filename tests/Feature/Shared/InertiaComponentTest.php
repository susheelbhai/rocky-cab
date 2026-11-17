<?php

use App\Models\Auth\User;
use Illuminate\Support\Facades\Route;

test('user dashboard renders without errors', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
})->group('inertia');

test('guest pages render without errors', function () {
    $routes = [
        'home',
        'login',
        'register',
    ];

    foreach ($routes as $route) {
        if (! Route::has($route)) {
            continue;
        }

        $response = $this->get(route($route));
        $response->assertStatus(200);
    }
})->group('inertia');

test('inertia responses include required props', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));

    $response->assertOk();

    // Check that Inertia props are present
    $content = $response->getContent();
    expect($content)->toContain('data-page');
})->group('inertia');
