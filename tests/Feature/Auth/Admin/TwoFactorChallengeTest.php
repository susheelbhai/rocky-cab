<?php

use App\Models\Auth\Admin;
use Laravel\Fortify\Features;

function enableAdminTwoFactor(): void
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

test('admin login with confirmed two factor redirects to the challenge', function () {
    enableAdminTwoFactor();

    $admin = Admin::factory()->create();
    $admin->forceFill([
        'two_factor_secret' => encrypt('test-secret'),
        'two_factor_recovery_codes' => encrypt(json_encode(['recovery-code-1'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    $this->post(route('admin.login'), [
        'login' => $admin->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.two-factor.login'));

    $this->assertGuest('admin');

    $this->post(route('admin.two-factor.login.store'), [
        'recovery_code' => 'recovery-code-1',
    ])->assertRedirect(route('admin.dashboard', absolute: false));

    $this->assertAuthenticated('admin');
});
