<?php

use Illuminate\Support\Facades\Route;

beforeEach(function () {
    if (! Route::has('register')) {
        $this->markTestSkipped('User auth routes not registered.');
    }
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('registration blade screen includes a required phone field', function () {
    config(['app.render_type' => 'blade']);

    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Phone number')
        ->assertSee('name="phone"', false);
});

test('registration blade screen includes password visibility toggles', function () {
    config(['app.render_type' => 'blade']);

    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Toggle password visibility', false)
        ->assertSee('Toggle confirm password visibility', false);
});

test('new users can register', function () {
    $response = $this->post(route('register'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'phone' => '9876543210',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'phone' => '9876543210',
    ]);
});

test('registration requires a phone number', function () {
    $response = $this->from(route('register'))->post(route('register'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertGuest();
    $response->assertSessionHasErrors('phone');
});
