<?php

use App\Models\Auth\Admin;

test('webpages admin index pages render without errors', function () {
    $admin = Admin::factory()->create();
    $this->actingAs($admin, 'admin');

    $routes = [
        'admin.userQuery.index',
        'admin.important_links.index',
        'admin.team.index',
        'admin.testimonial.index',
        'admin.portfolio.index',
        'admin.faq.index',
        'admin.gallery.index',
    ];

    foreach ($routes as $route) {
        $response = $this->get(route($route));
        $response->assertOk("Route {$route} failed to render");
    }
})->group('inertia');
