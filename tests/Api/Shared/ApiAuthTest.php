<?php

use App\Models\Auth\Admin;
use App\Models\Auth\User;
use App\Notifications\Auth\Admin\ResetPasswordNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Sanctum migration needed for token tests
    $this->artisan('migrate', ['--path' => 'vendor/laravel/sanctum/database/migrations', '--realpath' => true]);
    $this->admin = Admin::factory()->create();
    $this->user = User::factory()->create();
});

it('admin login returns token with valid credentials', function () {
    $response = $this->postJson('/api/v1/admin/login', [
        'login' => $this->admin->email,
        'password' => 'password',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data' => ['token', 'user'],
            'message',
        ])
        ->assertJson([
            'success' => true,
            'message' => 'Login successful',
        ]);

    expect($response->json('data.token'))->not->toBeEmpty();
});

it('user login returns token with valid credentials', function () {
    $response = $this->postJson('/api/v1/user/login', [
        'login' => $this->user->email,
        'password' => 'password',
    ]);

    $response->assertStatus(200)
        ->assertJson(['success' => true, 'message' => 'Login successful']);

    expect($response->json('data.token'))->not->toBeEmpty();
});

it('login with invalid credentials returns 422', function () {
    $response = $this->postJson('/api/v1/admin/login', [
        'login' => $this->admin->email,
        'password' => 'wrong-password',
    ]);

    $response->assertStatus(422)
        ->assertJsonStructure(['message', 'errors' => ['login']]);
});

it('login with missing fields returns 422', function () {
    $response = $this->postJson('/api/v1/admin/login', []);

    $response->assertStatus(422)
        ->assertJsonStructure(['errors' => ['login', 'password']]);
});

it('logout revokes current token', function () {
    $token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;

    $response = $this->withHeaders([
        'Authorization' => "Bearer {$token}",
    ])->postJson('/api/v1/admin/logout');

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'Logged out successfully',
        ]);

    // Verify the token is deleted from DB
    expect($this->admin->tokens()->count())->toBe(0);
});

it('user registration creates account and returns token', function () {
    $email = 'newuser_'.uniqid().'@example.com';

    $response = $this->postJson('/api/v1/user/register', [
        'name' => 'New User',
        'email' => $email,
        'phone' => '9876543210',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(201)
        ->assertJson([
            'success' => true,
            'message' => 'Registration successful',
        ])
        ->assertJsonStructure(['data' => ['token', 'user']]);
});

it('registration with duplicate email returns 422', function () {
    $response = $this->postJson('/api/v1/user/register', [
        'name' => 'Duplicate User',
        'email' => $this->user->email,
        'phone' => '9876543211',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(422)
        ->assertJsonStructure(['errors' => ['email']]);
});

it('unauthenticated request to protected endpoint returns 401 JSON', function () {
    $response = $this->getJson('/api/v1/admin/faq');

    $response->assertStatus(401);
    expect($response->json('message'))->toContain('Unauthenticated');
});

it('admin password reset email uses APP_URL not the request host', function () {
    Notification::fake();
    config(['app.url' => 'https://t21.test']);

    $this->postJson('http://192.168.1.32:8000/api/v1/admin/forgot-password', [
        'email' => $this->admin->email,
    ])->assertSuccessful();

    Notification::assertSentTo($this->admin, ResetPasswordNotification::class, function (ResetPasswordNotification $notification) {
        $url = $notification->toMail($this->admin)->actionUrl;

        expect($url)->toStartWith('https://t21.test/admin/reset-password/')
            ->and($url)->not->toContain('192.168.1.32');

        return true;
    });
});

it('user password reset email uses APP_URL not the request host', function () {
    if (! \Illuminate\Support\Facades\Route::has('password.reset')) {
        $this->markTestSkipped('User auth routes not registered.');
    }

    Notification::fake();
    config(['app.url' => 'https://t21.test']);

    $this->postJson('http://192.168.1.32:8000/api/v1/user/forgot-password', [
        'email' => $this->user->email,
    ])->assertSuccessful();

    Notification::assertSentTo($this->user, ResetPassword::class, function (ResetPassword $notification) {
        $url = $notification->toMail($this->user)->actionUrl;

        expect($url)->toStartWith('https://t21.test/reset-password/')
            ->and($url)->not->toContain('192.168.1.32');

        return true;
    });
});
