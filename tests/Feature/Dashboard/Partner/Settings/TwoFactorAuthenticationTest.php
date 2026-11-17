<?php

use App\Models\Auth\Partner;
use Laravel\Fortify\Features;

test('partner two factor settings page is forbidden when the subfeature is off', function () {
    config(['subfeatures_auth.two_factor.partner' => false]);

    $partner = Partner::factory()->create();

    $this->actingAs($partner, 'partner')
        ->get(route('partner.two-factor.show'))
        ->assertForbidden();
});

test('partner two factor settings page is displayed when enabled', function () {
    config([
        'subfeatures_auth.two_factor.partner' => true,
        'fortify.features' => array_merge(config('fortify.features', []), [
            Features::twoFactorAuthentication([
                'confirm' => true,
                'confirmPassword' => true,
            ]),
        ]),
    ]);

    $partner = Partner::factory()->create();

    $this->actingAs($partner, 'partner')
        ->get(route('partner.two-factor.show'))
        ->assertOk();
});
