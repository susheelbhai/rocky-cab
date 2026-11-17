<?php

use App\Models\Auth\Admin;
use App\Models\Auth\User;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    if (! Route::has('login') || ! Route::has('admin.login')) {
        $this->markTestSkipped('User/admin auth routes not registered.');
    }
});

test('user login ignores an intended url protected by another guard', function () {
    $user = User::factory()->create();

    $response = $this->withSession(['url.intended' => url('/admin/confirm-password')])
        ->post(route('login'), [
            'login' => $user->email,
            'password' => 'password',
        ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('admin login ignores an intended url protected by the user guard', function () {
    $admin = Admin::factory()->create();

    $response = $this->withSession(['url.intended' => url('/dashboard')])
        ->post(route('admin.login'), [
            'login' => $admin->email,
            'password' => 'password',
        ]);

    $this->assertAuthenticated('admin');
    $response->assertRedirect(route('admin.dashboard', absolute: false));
});

test('admin login follows an intended url protected by the admin guard', function () {
    $admin = Admin::factory()->create();
    $intended = url('/admin/confirm-password');

    $response = $this->withSession(['url.intended' => $intended])
        ->post(route('admin.login'), [
            'login' => $admin->email,
            'password' => 'password',
        ]);

    $this->assertAuthenticated('admin');
    $response->assertRedirect($intended);
});
