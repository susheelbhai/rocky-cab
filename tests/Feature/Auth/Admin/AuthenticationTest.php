<?php

use App\Models\Auth\Admin;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

test('admin login screen can be rendered', function () {
    $this->get(route('admin.login'))
        ->assertOk();
});

test('admin can authenticate and logout', function () {
    $admin = Admin::factory()->create();

    $response = $this->post(route('admin.login'), [
        'login' => $admin->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($admin, 'admin');
    $response->assertRedirect(route('admin.dashboard', absolute: false));

    $logout = $this->actingAs($admin, 'admin')
        ->post(route('admin.logout'));

    $this->assertGuest('admin');
    $logout->assertRedirect(route('admin.login', absolute: false));
});

test('admin cannot authenticate with invalid password', function () {
    $admin = Admin::factory()->create();

    $response = $this->post(route('admin.login'), [
        'login' => $admin->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest('admin');
    $response->assertSessionHasErrors('login');
});

test('admin login is rate limited', function () {
    $admin = Admin::factory()->create();
    $key = Str::transliterate(Str::lower($admin->email.'|127.0.0.1'));

    RateLimiter::hit($key, 5);

    $response = $this->from(route('admin.login'))->post(route('admin.login'), [
        'login' => $admin->email,
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors('login');
});

test('admin login blade screen matches inertia copy', function () {
    config(['app.render_type' => 'blade']);

    $this->get(route('admin.login'))
        ->assertOk()
        ->assertSee('Log in to your account')
        ->assertSee('Remember me')
        ->assertDontSee('Sign Me In')
        ->assertDontSee('Sign in your account');
});

test('admin login blade screen renders social providers', function () {
    config([
        'app.render_type' => 'blade',
        'services.supportedSocialProviders.admin' => [
            'google' => ['driver' => 'google'],
        ],
    ]);

    $this->get(route('admin.login'))
        ->assertOk()
        ->assertSee('Continue with Google')
        ->assertSee(route('admin.social.login', 'google'), false);
});

test('admin forgot password blade screen matches inertia copy', function () {
    config(['app.render_type' => 'blade']);

    $this->get(route('admin.password.request'))
        ->assertOk()
        ->assertSee('Forgot password')
        ->assertSee('Email Password Reset Link')
        ->assertSee('Or, return to')
        ->assertDontSee('Sign in your account');
});
