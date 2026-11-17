<?php

use App\Models\Auth\Admin;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Fortify\Features;

function enableAdminTwoFactorSettings(): void
{
    config([
        'subfeatures_auth.two_factor.admin' => true,
        'fortify.features' => array_merge(config('fortify.features', []), [
            Features::twoFactorAuthentication([
                'confirm' => true,
                'confirmPassword' => true,
            ]),
        ]),
    ]);
}

test('admin two factor settings page is forbidden when the subfeature is off', function () {
    config(['subfeatures_auth.two_factor.admin' => false]);

    $admin = Admin::factory()->create();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.two-factor.show'))
        ->assertForbidden();
});

test('admin two factor settings page is displayed when enabled', function () {
    enableAdminTwoFactorSettings();

    $admin = Admin::factory()->create();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.two-factor.show'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard/admin/settings/two-factor')
            ->where('twoFactorEnabled', false)
        );
});
