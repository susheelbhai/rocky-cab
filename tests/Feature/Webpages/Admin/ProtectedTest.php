<?php

test('admin guests are redirected from webpages protected routes', function (string $method, string $route, array $parameters) {
    $url = adminRouteUrl($route, $parameters);

    $response = $this->call($method, $url);

    $response->assertRedirect(route('admin.login', absolute: false));
})->with('webpagesAdminProtectedRoutes');

dataset('webpagesAdminProtectedRoutes', array_merge(
    [
        ['GET', 'admin.settings.general', []],
        ['PATCH', '/admin/setting/general', []],

        ['GET', 'admin.pages.authPage', []],
        ['PATCH', 'admin.pages.updateAuthPage', []],
        ['GET', 'admin.pages.homePage', []],
        ['PATCH', 'admin.pages.updateHomePage', []],
        ['GET', 'admin.pages.aboutPage', []],
        ['PATCH', 'admin.pages.updateAboutPage', []],
        ['GET', 'admin.pages.contactPage', []],
        ['PATCH', 'admin.pages.updateContactPage', []],
        ['GET', 'admin.pages.tncPage', []],
        ['PATCH', 'admin.pages.updateTncPage', []],
        ['GET', 'admin.pages.privacyPage', []],
        ['PATCH', 'admin.pages.updatePrivacyPage', []],
        ['GET', 'admin.pages.refundPage', []],
        ['PATCH', 'admin.pages.updateRefundPage', []],
        ['GET', 'admin.pages.dpdpPage', []],
        ['PATCH', 'admin.pages.updateDpdpPage', []],

        ['GET', 'admin.newsletter.index', []],
    ],
    [
        ['GET', 'admin.userQuery.index', []],
        ['GET', 'admin.userQuery.show', [1]],
        ['PUT', 'admin.userQuery.update', [1]],
    ],
    adminResourceRoutes('important_links'),
    adminResourceRoutes('team'),
    adminResourceRoutes('testimonial'),
    adminResourceRoutes('portfolio'),
    adminResourceRoutes('faq'),
));
