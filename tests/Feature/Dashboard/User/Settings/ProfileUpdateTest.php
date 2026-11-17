<?php

use App\Models\Auth\User;
use App\Notifications\Auth\ContactChangeOtpNotification;
use App\Services\Auth\ContactChangeOtpService;
use App\Support\PendingContactRecipient;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;

/**
 * Pull the plain OTP out of the faked ContactChangeOtpNotification sent to the
 * given new contact value. Requires Notification::fake() before the send.
 */
function capturedContactChangeOtp(string $newValue): string
{
    $captured = null;

    Notification::assertSentTo(
        new PendingContactRecipient(name: 'x', email: $newValue),
        ContactChangeOtpNotification::class,
        function (ContactChangeOtpNotification $notification) use (&$captured) {
            $property = new ReflectionProperty($notification, 'otp');
            $property->setAccessible(true);
            $captured = $property->getValue($notification);

            return true;
        },
    );

    return (string) $captured;
}

test('profile page is displayed', function () {
    config(['app.render_type' => 'blade']);

    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('profile.show'));

    $response
        ->assertOk()
        ->assertSee('Edit Profile', false)
        ->assertDontSee('Save Changes', false)
        ->assertDontSee('name="profile_pic"', false);
});

test('profile edit page is displayed', function () {
    config(['app.render_type' => 'blade']);

    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('profile.edit'));

    $response
        ->assertOk()
        ->assertSee('Save Changes', false)
        ->assertSee('name="profile_pic"', false);
});

test('profile show does not offer email verification when the subfeature is off', function () {
    config([
        'app.render_type' => 'blade',
        'subfeatures_auth.email_verification.user' => false,
        'versionSwitcher.pages.profile' => 'v3',
    ]);

    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get(route('profile.show'))
        ->assertOk()
        ->assertDontSee(route('verification.send'), false)
        ->assertDontSee('Verify Email', false);
});

test('profile show offers email verification when the subfeature is on', function () {
    config([
        'app.render_type' => 'blade',
        'subfeatures_auth.email_verification.user' => true,
        'versionSwitcher.pages.profile' => 'v3',
    ]);

    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get(route('profile.show'))
        ->assertOk()
        ->assertSee('Verify Email', false)
        ->assertSee(route('verification.send'), false);
});

test('profile page displays a formatted phone number in blade mode', function () {
    config(['app.render_type' => 'blade']);

    $user = User::factory()->create([
        'phone' => '+1 (352) 791-3952',
    ]);

    $this->actingAs($user)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('+1 (352) 791-3952', false)
        ->assertSee('type="tel"', false)
        ->assertDontSee('type="number"', false);
});

test('name can be updated immediately without verification', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Test User',
            'email' => $user->email,
            'phone' => $user->phone,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.show'));

    expect($user->refresh()->name)->toBe('Test User');
});

test('profile picture is stored on the user media collection', function () {
    Storage::fake('external_media');

    $user = User::factory()->create();
    $file = UploadedFile::fake()->image('avatar.jpg', 120, 120);

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'profile_pic' => $file,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.show'));

    $user->refresh()->unsetRelation('media');

    expect($user->getFirstMedia('profile_pic'))->not->toBeNull()
        ->and($user->profile_pic)->not->toContain('avatar.svg');
});

test('profile picture larger than 5mb is rejected and the existing photo is kept', function () {
    Storage::fake('external_media');

    $user = User::factory()->create();
    $existing = UploadedFile::fake()->image('current.jpg', 80, 80);
    $user->addMedia($existing)->toMediaCollection('profile_pic');
    $existingMediaId = $user->getFirstMedia('profile_pic')?->id;

    $tooLarge = UploadedFile::fake()->image('huge.jpg', 200, 200)->size(5121);

    $this->actingAs($user)
        ->from(route('profile.edit'))
        ->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'profile_pic' => $tooLarge,
        ])
        ->assertSessionHasErrors('profile_pic');

    $user->refresh()->unsetRelation('media');

    expect($user->getFirstMedia('profile_pic')?->id)->toBe($existingMediaId);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.show'));

    expect($user->refresh()->email_verified_at)->not->toBeNull();
});

test('changing email does not overwrite the stored email until the OTP is confirmed', function () {
    config(['mail.send_mail' => 1]);
    Notification::fake();

    $user = User::factory()->create(['email' => 'old@example.com']);

    $response = $this
        ->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => 'new@example.com',
            'phone' => $user->phone,
        ]);

    $response->assertSessionHasNoErrors();

    expect($user->refresh()->email)->toBe('old@example.com');

    $pending = app(ContactChangeOtpService::class)->pending('user', $user->id);
    expect($pending)->toHaveKey('email');
    expect($pending['email'])->toBe('new@example.com');

    Notification::assertSentTo(
        new PendingContactRecipient(name: 'x', email: 'new@example.com'),
        ContactChangeOtpNotification::class,
    );
});

test('profile show renders the pending contact OTP as connected slot inputs', function () {
    config([
        'app.render_type' => 'blade',
        'mail.send_mail' => 1,
    ]);
    Notification::fake();

    $user = User::factory()->create(['email' => 'old@example.com']);

    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => $user->name,
        'email' => 'new@example.com',
        'phone' => $user->phone,
    ]);

    $this->actingAs($user)
        ->get(route('profile.show'))
        ->assertSee('Confirm your new contact details', false)
        ->assertSee('new@example.com', false)
        ->assertSee('id="contact-otp-email-0"', false)
        ->assertSee('Confirm email address', false)
        ->assertSee('Resend code', false)
        ->assertSee('Cancel / use a different email address', false);
});

test('confirming the OTP applies the new email and marks it verified', function () {
    config([
        'mail.send_mail' => 1,
        'subfeatures_auth.email_verification.user' => true,
    ]);
    Notification::fake();

    $user = User::factory()->create(['email' => 'old@example.com']);

    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => $user->name,
        'email' => 'new@example.com',
        'phone' => $user->phone,
    ]);

    $code = capturedContactChangeOtp('new@example.com');

    $response = $this
        ->actingAs($user)
        ->patch(route('profile.confirm-contact-change'), [
            'field' => 'email',
            'code' => $code,
        ]);

    $response->assertSessionHasNoErrors();

    $user->refresh();

    expect($user->email)->toBe('new@example.com')
        ->and($user->email_verified_at)->not->toBeNull();

    Notification::assertNotSentTo($user, VerifyEmail::class);
});

test('a wrong OTP does not apply the new email', function () {
    config(['mail.send_mail' => 1]);
    Notification::fake();

    $user = User::factory()->create(['email' => 'old@example.com']);

    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => $user->name,
        'email' => 'new@example.com',
        'phone' => $user->phone,
    ]);

    $response = $this
        ->actingAs($user)
        ->from(route('profile.edit'))
        ->patch(route('profile.confirm-contact-change'), [
            'field' => 'email',
            'code' => '999999',
        ]);

    $response->assertSessionHasErrors('code');
    expect($user->refresh()->email)->toBe('old@example.com');
});

test('resending too soon is throttled and surfaces a resend error without a new send', function () {
    config(['mail.send_mail' => 1, 'otp.resend_cooldown_seconds' => 60]);
    Notification::fake();

    $user = User::factory()->create(['email' => 'old@example.com']);

    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => $user->name,
        'email' => 'new@example.com',
        'phone' => $user->phone,
    ]);

    $response = $this
        ->actingAs($user)
        ->from(route('profile.edit'))
        ->patch(route('profile.resend-contact-change'), [
            'field' => 'email',
        ]);

    $response
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHasErrors('resend');

    $resendError = session('errors')->get('resend')[0];
    expect($resendError)->toContain('before requesting another code');
    expect($resendError)->not->toContain('login');

    Notification::assertSentToTimes(
        new PendingContactRecipient(name: 'x', email: 'new@example.com'),
        ContactChangeOtpNotification::class,
        1,
    );

    expect(app(ContactChangeOtpService::class)->pending('user', $user->id))
        ->toHaveKey('email');
});

test('resending after the cooldown dispatches a fresh OTP', function () {
    config(['mail.send_mail' => 1, 'otp.resend_cooldown_seconds' => 60]);
    Notification::fake();

    $user = User::factory()->create(['email' => 'old@example.com']);

    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => $user->name,
        'email' => 'new@example.com',
        'phone' => $user->phone,
    ]);

    RateLimiter::clear(
        'contact_change_send:'.hash('sha256', "user:{$user->id}:email")
    );

    $response = $this
        ->actingAs($user)
        ->from(route('profile.edit'))
        ->patch(route('profile.resend-contact-change'), [
            'field' => 'email',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.show'));

    Notification::assertSentToTimes(
        new PendingContactRecipient(name: 'x', email: 'new@example.com'),
        ContactChangeOtpNotification::class,
        2,
    );
});

test('cancelling a pending email change discards it', function () {
    config(['mail.send_mail' => 1]);
    Notification::fake();

    $user = User::factory()->create(['email' => 'old@example.com']);

    $this->actingAs($user)->patch(route('profile.update'), [
        'name' => $user->name,
        'email' => 'new@example.com',
        'phone' => $user->phone,
    ]);

    expect(app(ContactChangeOtpService::class)->pending('user', $user->id))
        ->toHaveKey('email');

    $response = $this
        ->actingAs($user)
        ->patch(route('profile.cancel-contact-change'), [
            'field' => 'email',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('profile.show'));

    expect(app(ContactChangeOtpService::class)->pending('user', $user->id))
        ->not->toHaveKey('email');
    expect($user->refresh()->email)->toBe('old@example.com');
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('profile.destroy'), [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('home', absolute: false));

    $this->assertGuest();
    expect($user->fresh())->toBeNull();
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from(route('profile.edit'))
        ->delete(route('profile.destroy'), [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrors('password', null, 'userDeletion')
        ->assertRedirect(route('profile.edit'));

    expect($user->fresh())->not->toBeNull();
});
