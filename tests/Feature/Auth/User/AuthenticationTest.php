<?php

use App\Models\Auth\User;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

beforeEach(function () {
    if (! Route::has('login')) {
        $this->markTestSkipped('User auth routes not registered.');
    }
});

test('login screen can be rendered', function () {
    $response = $this->get(route('login'));

    $response->assertOk();
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login'), [
        'login' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post(route('login'), [
        'login' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $this->assertGuest();
    $response->assertRedirect(route('home'));
});

test('users are rate limited', function () {
    $user = User::factory()->create();
    $key = Str::transliterate(Str::lower($user->email.'|127.0.0.1'));

    RateLimiter::hit($key, 5);

    $response = $this->from(route('login'))->post(route('login'), [
        'login' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors('login');
});

test('user login blade screen matches inertia copy', function () {
    config(['app.render_type' => 'blade']);

    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Log in to your account')
        ->assertSee('Remember me')
        ->assertSee('Sign up');
});
