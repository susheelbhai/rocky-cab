<?php

use App\Models\Auth\Admin;
use App\Models\Auth\User;
use Laravel\Fortify\Features;

function enableUserTwoFactorForReset(): void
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

function userWithTwoFactorEnabled(): User
{
    $user = User::factory()->create();
    $user->forceFill([
        'two_factor_secret' => encrypt('test-secret'),
        'two_factor_recovery_codes' => encrypt(json_encode(['recovery-code-1'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    return $user;
}

test('admin can reset a users two factor authentication', function () {
    enableUserTwoFactorForReset();

    $admin = Admin::factory()->create();
    $user = userWithTwoFactorEnabled();

    $this->actingAs($admin, 'admin')
        ->post(route('admin.two-factor.reset', ['role' => 'user', 'id' => $user->id]))
        ->assertRedirect();

    $user->refresh();

    expect($user->two_factor_secret)->toBeNull()
        ->and($user->two_factor_recovery_codes)->toBeNull()
        ->and($user->two_factor_confirmed_at)->toBeNull()
        ->and($user->hasEnabledTwoFactorAuthentication())->toBeFalse();
});

test('admin cannot reset two factor when it is not enabled', function () {
    enableUserTwoFactorForReset();

    $admin = Admin::factory()->create();
    $user = User::factory()->create();

    $this->actingAs($admin, 'admin')
        ->post(route('admin.two-factor.reset', ['role' => 'user', 'id' => $user->id]))
        ->assertStatus(422);
});

test('admin cannot reset two factor when the role subfeature is off', function () {
    config(['subfeatures_auth.two_factor.user' => false]);

    $admin = Admin::factory()->create();
    $user = userWithTwoFactorEnabled();

    $this->actingAs($admin, 'admin')
        ->post(route('admin.two-factor.reset', ['role' => 'user', 'id' => $user->id]))
        ->assertNotFound();
});

test('guests cannot reset two factor', function () {
    $user = User::factory()->create();

    $this->post(route('admin.two-factor.reset', ['role' => 'user', 'id' => $user->id]))
        ->assertRedirect(route('admin.login', absolute: false));
});


