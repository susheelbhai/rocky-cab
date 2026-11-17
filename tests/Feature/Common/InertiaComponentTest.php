<?php

use App\Models\Auth\Admin;
use Spatie\Permission\Models\Role;

test('common admin index pages render without errors', function () {
    $admin = Admin::factory()->create();

    $superAdminRole = Role::firstOrCreate([
        'name' => 'Super Admin',
        'guard_name' => 'admin',
    ]);
    $admin->assignRole($superAdminRole);

    $this->actingAs($admin, 'admin');

    $routes = [
        'admin.admin.index',
        'admin.user.index',
        'admin.role.index',
        'admin.permission.index',
        'admin.partner.index',
    ];

    foreach ($routes as $route) {
        $response = $this->get(route($route));
        $response->assertOk("Route {$route} failed to render");
    }
})->group('inertia');
