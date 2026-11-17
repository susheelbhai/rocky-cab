<?php

use App\Models\Auth\Admin;
use App\Models\Auth\User;
use Laravel\Fortify\Features;

function enableUserTwoFactorForApiReset(): void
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

function userWithTwoFactorEnabledForApi(): User
{
    $user = User::factory()->create();
    $user->forceFill([
        'two_factor_secret' => encrypt('test-secret'),
        'two_factor_recovery_codes' => encrypt(json_encode(['recovery-code-1'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    return $user;
}

test('admin api can reset a users two factor authentication', function () {
    enableUserTwoFactorForApiReset();

    $admin = Admin::factory()->create();
    $user = userWithTwoFactorEnabledForApi();
    $token = $admin->createToken('admin-token', ['role:admin'])->plainTextToken;

    $this->withToken($token)
        ->postJson("/api/v1/admin/two-factor/user/{$user->id}/reset")
        ->assertSuccessful()
        ->assertJsonPath('success', true);

    $user->refresh();

    expect($user->hasEnabledTwoFactorAuthentication())->toBeFalse();
});
