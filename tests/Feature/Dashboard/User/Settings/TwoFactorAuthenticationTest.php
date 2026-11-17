<?php

use App\Models\Auth\Admin;
use App\Models\Auth\User;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use PragmaRX\Google2FA\Google2FA;

function enableUserTwoFactorSettings(): void
{
    config([
        'subfeatures_auth.two_factor.user' => true,
        'fortify.features' => array_merge(config('fortify.features', []), [
            Features::twoFactorAuthentication([
                'confirm' => true,
                'confirmPassword' => true,
            ]),
        ]),
    ]);
}

test('two factor settings page is forbidden when the subfeature is off', function () {
    config(['subfeatures_auth.two_factor.user' => false]);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('two-factor.show'))
        ->assertForbidden();
});

test('two factor settings page can be rendered when enabled', function () {
    enableUserTwoFactorSettings();

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('two-factor.show'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard/user/settings/two-factor')
            ->where('twoFactorEnabled', false)
        );
});

test('two factor can be enabled from settings', function () {
    enableUserTwoFactorSettings();

    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('two-factor.enable'))
        ->assertRedirect()
        ->assertSessionMissing('success');

    $user->refresh();

    expect($user->two_factor_secret)->not->toBeNull();
});

test('user two factor settings use the user not a logged in admin', function () {
    enableUserTwoFactorSettings();

    $admin = Admin::factory()->create();
    $admin->forceFill([
        'two_factor_secret' => encrypt('admin-secret'),
        'two_factor_recovery_codes' => encrypt(json_encode(['admin-recovery'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    $user = User::factory()->create();

    $this->actingAs($admin, 'admin')
        ->actingAs($user, 'web')
        ->get(route('two-factor.show'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('twoFactorEnabled', false)
        );

    $this->actingAs($admin, 'admin')
        ->actingAs($user, 'web')
        ->post(route('two-factor.enable'))
        ->assertRedirect();

    $user->refresh();
    $admin->refresh();

    expect($user->two_factor_secret)->not->toBeNull()
        ->and($admin->hasEnabledTwoFactorAuthentication())->toBeTrue();
});

test('blade two factor enable shows a qr code and does not confirm yet', function () {
    enableUserTwoFactorSettings();
    config(['app.render_type' => 'blade']);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('two-factor.show'))
        ->post(route('two-factor.enable'))
        ->assertRedirect();

    $user->refresh();

    expect($user->two_factor_secret)->not->toBeNull()
        ->and($user->two_factor_confirmed_at)->toBeNull()
        ->and($user->hasEnabledTwoFactorAuthentication())->toBeFalse();

    $this->actingAs($user)
        ->get(route('two-factor.show'))
        ->assertOk()
        ->assertSee('Finish enabling two-factor authentication')
        ->assertSee('Scan the following QR code')
        ->assertSee('Confirm and enable')
        ->assertDontSee('Two-factor authentication is enabled.');
});

test('blade two factor confirm enables authentication with a valid code', function () {
    enableUserTwoFactorSettings();
    config(['app.render_type' => 'blade']);

    $user = User::factory()->create();

    $this->actingAs($user)->post(route('two-factor.enable'));

    $user->refresh();

    $secret = Fortify::currentEncrypter()->decrypt($user->two_factor_secret);
    $code = app(Google2FA::class)->getCurrentOtp($secret);

    $this->actingAs($user)
        ->from(route('two-factor.show'))
        ->post(route('two-factor.confirm'), [
            'code' => $code,
        ])
        ->assertRedirect();

    expect($user->refresh()->hasEnabledTwoFactorAuthentication())->toBeTrue();
});
