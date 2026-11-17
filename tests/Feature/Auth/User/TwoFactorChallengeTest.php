<?php

use App\Models\Auth\User;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Fortify\Features;

function enableUserTwoFactor(): void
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

function userWithTwoFactor(): User
{
    $user = User::factory()->create();

    $user->forceFill([
        'two_factor_secret' => encrypt('test-secret'),
        'two_factor_recovery_codes' => encrypt(json_encode(['recovery-code-1'])),
        'two_factor_confirmed_at' => now(),
    ])->save();

    return $user;
}

beforeEach(function () {
    if (! \Illuminate\Support\Facades\Route::has('login')) {
        $this->markTestSkipped('User auth routes not registered.');
    }
});

test('two factor is skipped during login when the subfeature is off', function () {
    config(['subfeatures_auth.two_factor.user' => false]);

    $user = userWithTwoFactor();

    $this->post(route('login'), [
        'login' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});

test('two factor challenge redirects to login when not authenticated', function () {
    enableUserTwoFactor();

    $this->get(route('two-factor.login'))
        ->assertRedirect(route('login'));
});

test('login with confirmed two factor redirects to the challenge', function () {
    enableUserTwoFactor();
    $user = userWithTwoFactor();

    $this->post(route('login'), [
        'login' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('two-factor.login'));

    $this->assertGuest();

    $this->get(route('two-factor.login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/two-factor-challenge')
        );
});

test('a valid recovery code completes the two factor challenge', function () {
    enableUserTwoFactor();
    $user = userWithTwoFactor();

    $this->post(route('login'), [
        'login' => $user->email,
        'password' => 'password',
    ]);

    $this->post(route('two-factor.login.store'), [
        'recovery_code' => 'recovery-code-1',
    ])->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});
