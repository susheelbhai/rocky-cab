<?php

test('admin guests are redirected from common protected routes', function (string $method, string $route, array $parameters) {
    $url = adminRouteUrl($route, $parameters);

    $response = $this->call($method, $url);

    $response->assertRedirect(route('admin.login', absolute: false));
})->with('commonAdminProtectedRoutes');

dataset('commonAdminProtectedRoutes', array_merge(
    [
        ['GET', 'admin.forms.simple', []],
        ['GET', 'admin.forms.editor', []],
        ['GET', 'admin.forms.date', []],
        ['GET', 'admin.forms.select', []],
        ['GET', 'admin.forms.file', []],
        ['GET', 'admin.forms.image', []],
        ['GET', 'admin.forms.other', []],
        ['GET', 'admin.forms.search', []],
        ['PATCH', 'admin.forms.simple.store', []],
        ['PATCH', 'admin.forms.editor.store', []],
        ['GET', 'admin.forms.wizard', []],
        ['PATCH', 'admin.forms.wizard.partial_update', []],
        ['PATCH', 'admin.forms.wizard.submit', []],
    ],
    adminResourceRoutes('admin'),
    adminResourceRoutes('role'),
    adminResourceRoutes('permission'),
    adminResourceRoutes('partner'),
    adminResourceRoutes('user'),
));
