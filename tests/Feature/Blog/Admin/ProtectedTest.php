<?php

test('admin guests are redirected from blog protected routes', function (string $method, string $route, array $parameters) {
    $url = adminRouteUrl($route, $parameters);

    $response = $this->call($method, $url);

    $response->assertRedirect(route('admin.login', absolute: false));
})->with('blogAdminProtectedRoutes');

dataset('blogAdminProtectedRoutes', adminResourceRoutes('blog'));
