<?php

use App\Models\Auth\Admin;
use App\Models\Auth\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('migrate', ['--path' => 'vendor/laravel/sanctum/database/migrations', '--realpath' => true]);
    $this->admin = Admin::factory()->create();
    $this->user = User::factory()->create();
    $this->adminToken = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;
    $this->userToken = $this->user->createToken('user-token', ['role:user'])->plainTextToken;
});

it('allows a token on matching role API routes', function () {
    $this->withHeaders([
        'Authorization' => "Bearer {$this->adminToken}",
        'Accept' => 'application/json',
    ])->getJson('/api/v1/admin/faq')
        ->assertOk();
});

it('rejects a token on a different role API route', function () {
    $this->withHeaders([
        'Authorization' => "Bearer {$this->adminToken}",
        'Accept' => 'application/json',
    ])->postJson('/api/v1/user/logout')
        ->assertForbidden()
        ->assertJson([
            'success' => false,
            'status_code' => 403,
        ]);
});

it('rejects a user token on admin API routes', function () {
    $this->withHeaders([
        'Authorization' => "Bearer {$this->userToken}",
        'Accept' => 'application/json',
    ])->postJson('/api/v1/admin/logout')
        ->assertForbidden()
        ->assertJson([
            'success' => false,
            'status_code' => 403,
        ]);
});
