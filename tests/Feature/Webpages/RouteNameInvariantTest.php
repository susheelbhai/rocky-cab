<?php

use Illuminate\Support\Facades\Route;

test('webpages route names are registered', function () {
    $expectedRoutes = [
        // Admin - Notifications
        'admin.notification.index',
        'admin.notification.show',

        // Admin - Settings
        'admin.settings.general',

        // Admin - Pages
        'admin.pages.authPage',
        'admin.pages.updateAuthPage',
        'admin.pages.homePage',
        'admin.pages.updateHomePage',
        'admin.pages.aboutPage',
        'admin.pages.updateAboutPage',
        'admin.pages.contactPage',
        'admin.pages.updateContactPage',
        'admin.pages.tncPage',
        'admin.pages.updateTncPage',
        'admin.pages.privacyPage',
        'admin.pages.updatePrivacyPage',
        'admin.pages.refundPage',
        'admin.pages.updateRefundPage',
        'admin.pages.dpdpPage',
        'admin.pages.updateDpdpPage',

        // Admin - Resources
        'admin.userQuery.index',
        'admin.userQuery.show',
        'admin.userQuery.update',
        'admin.important_links.index',
        'admin.important_links.create',
        'admin.important_links.store',
        'admin.important_links.show',
        'admin.important_links.edit',
        'admin.important_links.update',
        'admin.important_links.destroy',
        'admin.team.index',
        'admin.team.create',
        'admin.team.store',
        'admin.team.show',
        'admin.team.edit',
        'admin.team.update',
        'admin.team.destroy',
        'admin.testimonial.index',
        'admin.testimonial.create',
        'admin.testimonial.store',
        'admin.testimonial.show',
        'admin.testimonial.edit',
        'admin.testimonial.update',
        'admin.testimonial.destroy',
        'admin.portfolio.index',
        'admin.portfolio.create',
        'admin.portfolio.store',
        'admin.portfolio.show',
        'admin.portfolio.edit',
        'admin.portfolio.update',
        'admin.portfolio.destroy',
        'admin.faq.index',
        'admin.faq.create',
        'admin.faq.store',
        'admin.faq.show',
        'admin.faq.edit',
        'admin.faq.update',
        'admin.faq.destroy',
        'admin.newsletter.index',
        'admin.gallery.index',
        'admin.gallery.create',
        'admin.gallery.store',
        'admin.gallery.show',
        'admin.gallery.edit',
        'admin.gallery.update',
        'admin.gallery.destroy',
        'admin.role.index',
        'admin.role.create',
        'admin.role.store',
        'admin.role.show',
        'admin.role.edit',
        'admin.role.update',
        'admin.role.destroy',
        'admin.permission.index',
        'admin.permission.create',
        'admin.permission.store',
        'admin.permission.show',
        'admin.permission.edit',
        'admin.permission.update',
        'admin.permission.destroy',

        // User - Public pages
        'home',
        'about',
        'contact',
        'newsletter',
        'privacy',
        'tnc',
        'refund',
        'faq',
        'dpdp-consent.store',
    ];

    $registeredNames = collect(Route::getRoutes()->getRoutes())
        ->map(fn ($route) => $route->getName())
        ->filter()
        ->toArray();

    $missing = array_diff($expectedRoutes, $registeredNames);
    expect($missing)->toBeEmpty(
        'Missing Webpages route names: '.implode(', ', $missing)
    );
});
