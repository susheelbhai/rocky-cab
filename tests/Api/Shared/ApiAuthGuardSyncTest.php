<?php

use App\Models\Auth\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('migrate', ['--path' => 'vendor/laravel/sanctum/database/migrations', '--realpath' => true]);
    $this->admin = Admin::factory()->create();
    $this->token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;
});

it('syncs sanctum user to role session guard on API requests', function () {
    expect(Auth::guard('admin')->user())->toBeNull();

    $this->withHeaders([
        'Authorization' => "Bearer {$this->token}",
        'Accept' => 'application/json',
    ])->getJson('/api/v1/admin/faq');

    expect(Auth::guard('admin')->user())->not->toBeNull()
        ->and(Auth::guard('admin')->id())->toBe($this->admin->id);
});
