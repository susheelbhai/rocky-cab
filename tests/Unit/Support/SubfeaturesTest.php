<?php

use App\Support\Subfeatures;
use Tests\TestCase;

uses(TestCase::class);

test('enabled is true when the path is empty', function () {
    expect(Subfeatures::enabled(null))->toBeTrue()
        ->and(Subfeatures::enabled(''))->toBeTrue();
});

test('enabled reads nested flags from the shared tree', function () {
    config(['subfeatures_auth.two_factor.user' => false]);

    expect(Subfeatures::enabled('auth.two_factor.user'))->toBeFalse();

    config(['subfeatures_auth.two_factor.user' => true]);

    expect(Subfeatures::enabled('auth.two_factor.user'))->toBeTrue();
});

test('filterMenu drops items whose subfeature is off', function () {
    config(['subfeatures_auth.two_factor.user' => false]);

    $filtered = Subfeatures::filterMenu([
        ['name' => 'Profile', 'routeName' => 'profile.edit'],
        ['name' => 'Two-Factor Auth', 'routeName' => 'two-factor.show', 'subfeature' => 'auth.two_factor.user'],
        ['name' => 'Logout', 'routeName' => 'logout'],
    ]);

    expect($filtered)->toHaveCount(2)
        ->and(array_column($filtered, 'name'))->not->toContain('Two-Factor Auth')
        ->and(array_column($filtered, 'name'))->toContain('Profile');
});

test('filterMenu keeps a two factor item when the flag is on', function () {
    config(['subfeatures_auth.two_factor.user' => true]);

    $filtered = Subfeatures::filterMenu([
        ['name' => 'Two-Factor Auth', 'routeName' => 'two-factor.show', 'subfeature' => 'auth.two_factor.user'],
    ]);

    expect($filtered)->toHaveCount(1)
        ->and($filtered[0]['name'])->toBe('Two-Factor Auth');
});

test('filterMenu recurses into children', function () {
    config(['subfeatures_auth.two_factor.admin' => false]);

    $filtered = Subfeatures::filterMenu([
        [
            'name' => 'Settings',
            'children' => [
                ['name' => 'Profile', 'routeName' => 'admin.profile.edit'],
                ['name' => 'Two-Factor Auth', 'routeName' => 'admin.two-factor.show', 'subfeature' => 'auth.two_factor.admin'],
            ],
        ],
    ]);

    expect($filtered)->toHaveCount(1)
        ->and($filtered[0]['children'])->toHaveCount(1)
        ->and($filtered[0]['children'][0]['name'])->toBe('Profile');
});
