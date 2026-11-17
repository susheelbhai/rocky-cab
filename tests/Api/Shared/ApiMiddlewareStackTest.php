<?php

use App\Models\Auth\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\SubstituteBindings;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Sanctum migration needed for token tests
    $this->artisan('migrate', ['--path' => 'vendor/laravel/sanctum/database/migrations', '--realpath' => true]);
    $this->admin = Admin::factory()->create();
});

it('API routes return JSON content type', function () {
    $token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;

    $response = $this->withHeaders([
        'Authorization' => "Bearer {$token}",
    ])->get('/api/v1/admin/faq');

    expect($response->headers->get('Content-Type'))->toContain('application/json');
});

it('API routes do not include Set-Cookie session headers', function () {
    $token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;

    $response = $this->withHeaders([
        'Authorization' => "Bearer {$token}",
    ])->get('/api/v1/admin/faq');

    // API responses should not set session cookies
    expect((string) $response->headers->get('Set-Cookie'))->not->toContain('laravel_session');
});

it('API routes wrap response in JSON envelope', function () {
    $token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;

    $response = $this->withHeaders([
        'Authorization' => "Bearer {$token}",
    ])->getJson('/api/v1/admin/faq');

    $response->assertStatus(200)
        ->assertJsonStructure(['success', 'data', 'message'])
        ->assertJson(['success' => true]);
});

it('unauthenticated API requests get 401 JSON not redirect', function () {
    $response = $this->getJson('/api/v1/admin/faq');

    $response->assertStatus(401);
    expect($response->json('message'))->toContain('Unauthenticated');
});

it('API routes include SubstituteBindings middleware for route model binding', function () {
    $route = app('router')->getRoutes()->getByName('api.admin.faq.show');

    expect($route)->not->toBeNull();

    $middleware = $route->gatherMiddleware();

    expect($middleware)->toContain(SubstituteBindings::class);
});
