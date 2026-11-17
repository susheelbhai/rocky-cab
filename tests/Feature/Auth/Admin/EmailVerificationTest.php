<?php

use App\Models\Auth\Admin;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Fortify\Features;

function enableAdminEmailVerification(): void
{
    config([
        'subfeatures_auth.email_verification.admin' => true,
        'fortify.features' => array_merge(config('fortify.features', []), [
            Features::emailVerification(),
        ]),
    ]);
}

beforeEach(function () {
    enableAdminEmailVerification();
});

test('admin email verification screen can be rendered', function () {
    $admin = Admin::factory()->create(['email_verified_at' => null]);

    $response = $this->actingAs($admin, 'admin')
        ->get(route('admin.verification.notice'));

    $response->assertOk();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('auth/admin/verify-email')
    );
});

test('admin email can be verified', function () {
    $admin = Admin::factory()->create(['email_verified_at' => null]);

    Event::fake();

    $verificationUrl = URL::temporarySignedRoute(
        'admin.verification.verify',
        now()->addMinutes(60),
        ['id' => $admin->id, 'hash' => sha1($admin->email)]
    );

    $response = $this->actingAs($admin, 'admin')->get($verificationUrl);

    Event::assertDispatched(Verified::class);
    expect($admin->fresh()->hasVerifiedEmail())->toBeTrue();
    $response->assertRedirect(route('dashboard', absolute: false).'?verified=1');
});

test('admin email is not verified with invalid hash', function () {
    $admin = Admin::factory()->create(['email_verified_at' => null]);

    $verificationUrl = URL::temporarySignedRoute(
        'admin.verification.verify',
        now()->addMinutes(60),
        ['id' => $admin->id, 'hash' => sha1('wrong-email')]
    );

    $this->actingAs($admin, 'admin')->get($verificationUrl);

    expect($admin->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('admin email is not verified with invalid user id', function () {
    $admin = Admin::factory()->create(['email_verified_at' => null]);

    $verificationUrl = URL::temporarySignedRoute(
        'admin.verification.verify',
        now()->addMinutes(60),
        ['id' => 123, 'hash' => sha1($admin->email)]
    );

    $this->actingAs($admin, 'admin')->get($verificationUrl);

    expect($admin->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('verified admin is redirected to dashboard from verification prompt', function () {
    $admin = Admin::factory()->create(['email_verified_at' => now()]);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.verification.notice'))
        ->assertRedirect(route('admin.dashboard', absolute: false));
});

test('already verified admin visiting verification link is redirected without firing event again', function () {
    $admin = Admin::factory()->create(['email_verified_at' => now()]);

    Event::fake();

    $verificationUrl = URL::temporarySignedRoute(
        'admin.verification.verify',
        now()->addMinutes(60),
        ['id' => $admin->id, 'hash' => sha1($admin->email)]
    );

    $this->actingAs($admin, 'admin')->get($verificationUrl)
        ->assertRedirect(route('dashboard', absolute: false).'?verified=1');

    Event::assertNotDispatched(Verified::class);
    expect($admin->fresh()->hasVerifiedEmail())->toBeTrue();
});

test('admin verification prompt is forbidden when email verification is off', function () {
    config(['subfeatures_auth.email_verification.admin' => false]);

    $admin = Admin::factory()->create(['email_verified_at' => null]);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.verification.notice'))
        ->assertForbidden();
});

test('unverified admin is redirected from the dashboard when email verification is on', function () {
    $admin = Admin::factory()->create(['email_verified_at' => null]);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('admin.verification.notice'));
});

test('unverified admin can still visit the profile page when email verification is on', function () {
    $admin = Admin::factory()->create(['email_verified_at' => null]);

    $this->actingAs($admin, 'admin')
        ->get(route('admin.profile.edit'))
        ->assertOk();
});
