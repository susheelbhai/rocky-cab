<?php

use App\Models\Auth\Admin;

test('admin guests are redirected from protected routes', function (string $method, string $route, array $parameters) {
    $url = adminRouteUrl($route, $parameters);

    $response = $this->call($method, $url);

    $response->assertRedirect(route('admin.login', absolute: false));
})->with('adminProtectedRoutes');

test('admin can access dashboard and notifications', function () {
    $admin = Admin::unguarded(function () {
        return Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);
    });

    $this->actingAs($admin, 'admin')
        ->get(route('admin.dashboard'))
        ->assertOk();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.notification.index'))
        ->assertOk();
});

dataset('adminProtectedRoutes', [
    ['GET', 'admin.dashboard', []],
    ['GET', 'admin.notification.index', []],
    ['GET', 'admin.notification.show', [1]],
    ['GET', 'admin.password.edit', []],
    ['PUT', 'admin.password.update', []],
    ['GET', 'admin.appearance.edit', []],
    ['GET', 'admin.two-factor.show', []],
    ['GET', 'admin.verification.notice', []],
    ['GET', 'admin.verification.verify', ['id' => 1, 'hash' => sha1('test@example.com')]],
    ['POST', 'admin.verification.send', []],
    ['GET', 'admin.password.confirm', []],
    ['POST', 'admin.logout', []],
    ['GET', '/admin/settings', []],
    ['GET', '/admin/settings/profile', []],
    ['PATCH', '/admin/settings/profile', []],
    ['DELETE', '/admin/settings/profile', []],
    ['GET', '/admin/settings/password', []],
    ['PUT', '/admin/settings/password', []],
    ['GET', '/admin/settings/appearance', []],
    ['GET', '/admin/settings/two-factor', []],
]);
