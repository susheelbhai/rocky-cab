<?php

use App\Support\NotificationLinkResolver;

test('notification link resolver returns stored screen and params', function () {
    $result = NotificationLinkResolver::destination([
        'screen' => 'admin.userQuery.show',
        'params' => ['userQuery' => 12],
    ]);

    expect($result)->toBe([
        'screen' => 'admin.userQuery.show',
        'params' => ['userQuery' => 12],
    ]);
});

test('notification link resolver treats legacy route key as screen', function () {
    $result = NotificationLinkResolver::destination([
        'route' => 'admin.dashboard',
        'params' => [],
    ]);

    expect($result)->toBe([
        'screen' => 'admin.dashboard',
        'params' => [],
    ]);
});

test('notification link resolver falls back to legacy url', function () {
    expect(NotificationLinkResolver::url([
        'url' => '/legacy-admin',
    ]))->toBe('/legacy-admin');
});

test('notification link resolver formats api payload with screen and params', function () {
    $result = NotificationLinkResolver::forApi([
        'type' => 'contact_form',
        'title' => 'New Contact Form Submission',
        'url' => 'https://old.example.test/admin/userQuery/4',
        'screen' => 'admin.userQuery.show',
        'params' => ['userQuery' => 4],
        'data' => ['id' => 4],
    ]);

    expect($result)->toMatchArray([
        'type' => 'contact_form',
        'title' => 'New Contact Form Submission',
        'screen' => 'admin.userQuery.show',
        'params' => ['userQuery' => 4],
        'data' => ['id' => 4],
    ]);
    expect($result)->not->toHaveKey('url');
});
