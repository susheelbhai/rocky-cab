<?php

use App\Models\Auth\User;
use Laravel\Fortify\Features;

function enableUserTwoFactorApi(): void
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

test('api login returns a two factor token when 2fa is enabled', function () {
    enableUserTwoFactorApi();

    $user = User::factory()->create();
    $user->forceFill([
        'two_factor_secret' => encrypt('test-secret'),
        'two_factor_recovery_codes' => encrypt(json_encode(['recovery-code-1'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    $response = $this->postJson('/api/v1/user/login', [
        'login' => $user->email,
        'password' => 'password',
    ]);

    $response->assertSuccessful()
        ->assertJsonPath('data.two_factor', true)
        ->assertJsonStructure(['data' => ['two_factor', 'two_factor_token']]);

    expect($response->json('data.token'))->toBeNull();

    $challenge = $this->postJson('/api/v1/user/two-factor-challenge', [
        'two_factor_token' => $response->json('data.two_factor_token'),
        'recovery_code' => 'recovery-code-1',
    ]);

    $challenge->assertSuccessful()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data' => ['token', 'user']]);

    expect($challenge->json('data.token'))->not->toBeEmpty();
});

test('api login issues a token immediately when 2fa is off', function () {
    config(['subfeatures_auth.two_factor.user' => false]);

    $user = User::factory()->create();
    $user->forceFill([
        'two_factor_secret' => encrypt('test-secret'),
        'two_factor_recovery_codes' => encrypt(json_encode(['recovery-code-1'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    $this->postJson('/api/v1/user/login', [
        'login' => $user->email,
        'password' => 'password',
    ])->assertSuccessful()
        ->assertJsonStructure(['data' => ['token', 'user']]);
});
