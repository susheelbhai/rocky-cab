<?php

use App\Models\Auth\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('migrate', ['--path' => 'vendor/laravel/sanctum/database/migrations', '--realpath' => true]);
    $this->admin = Admin::factory()->create([
        'name' => 'Admin User',
        'email' => 'admin.profile@example.com',
        'phone' => '9000001101',
    ]);
    $this->token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;
});

it('updates admin profile via API without return type error', function () {
    // Tests force SEND_MAIL/SMS/WhatsApp off, so email and phone apply immediately
    // (no delivery channel means OTP verification is impossible).
    $this->withHeaders([
        'Authorization' => "Bearer {$this->token}",
        'Accept' => 'application/json',
    ])->patchJson('/api/v1/admin/profile', [
        'name' => 'Updated Admin',
        'email' => 'updated.profile@example.com',
        'phone' => '9000001102',
    ])
        ->assertOk()
        ->assertJson([
            'success' => true,
        ]);

    $this->assertDatabaseHas('admins', [
        'id' => $this->admin->id,
        'name' => 'Updated Admin',
        'email' => 'updated.profile@example.com',
        'phone' => '9000001102',
    ]);
});
