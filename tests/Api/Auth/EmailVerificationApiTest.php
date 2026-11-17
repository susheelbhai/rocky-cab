<?php

use App\Models\Auth\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Laravel\Fortify\Features;

function enableEmailVerificationApiForUser(): void
{
    config([
        'subfeatures_auth.email_verification.user' => true,
        'fortify.features' => array_merge(config('fortify.features', []), [
            Features::emailVerification(),
        ]),
    ]);
}

test('api dashboard is forbidden for an unverified user when email verification is on', function () {
    enableEmailVerificationApiForUser();

    $user = User::factory()->unverified()->create();
    $token = $user->createToken('user-token', ['role:user'])->plainTextToken;

    $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
        'Accept' => 'application/json',
    ])->getJson('/api/v1/user/dashboard')
        ->assertForbidden();
});

test('api profile remains accessible for an unverified user when email verification is on', function () {
    enableEmailVerificationApiForUser();

    $user = User::factory()->unverified()->create();
    $token = $user->createToken('user-token', ['role:user'])->plainTextToken;

    $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
        'Accept' => 'application/json',
    ])->getJson('/api/v1/user/profile')
        ->assertSuccessful();
});

test('api logout remains accessible for an unverified user when email verification is on', function () {
    enableEmailVerificationApiForUser();

    $user = User::factory()->unverified()->create();
    $token = $user->createToken('user-token', ['role:user'])->plainTextToken;

    $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
        'Accept' => 'application/json',
    ])->postJson('/api/v1/user/logout')
        ->assertSuccessful();
});

test('api can resend the verification email when the subfeature is on', function () {
    enableEmailVerificationApiForUser();
    Notification::fake();

    $user = User::factory()->unverified()->create();
    $token = $user->createToken('user-token', ['role:user'])->plainTextToken;

    $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
        'Accept' => 'application/json',
    ])->postJson('/api/v1/user/email/verification-notification')
        ->assertSuccessful();

    Notification::assertSentTo($user, VerifyEmail::class);
});

test('api resend is forbidden when email verification is off', function () {
    config(['subfeatures_auth.email_verification.user' => false]);

    $user = User::factory()->unverified()->create();
    $token = $user->createToken('user-token', ['role:user'])->plainTextToken;

    $this->withHeaders([
        'Authorization' => 'Bearer '.$token,
        'Accept' => 'application/json',
    ])->postJson('/api/v1/user/email/verification-notification')
        ->assertForbidden();
});
