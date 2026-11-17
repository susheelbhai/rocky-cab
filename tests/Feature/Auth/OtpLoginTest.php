<?php

use App\Models\Auth\Admin;
use App\Models\Auth\User;
use App\Notifications\Auth\LoginOtpNotification;
use App\Services\Auth\OtpLoginService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

test('admin can authenticate with otp and logout', function () {
    Notification::fake();
    config(['mail.send_mail' => 1, 'sms.enabled' => 0, 'whatsapp.send_msg' => 0]);

    $admin = Admin::factory()->create();

    $this->post(route('admin.login.otp.send'), [
        'identifier' => $admin->email,
    ])->assertRedirect();

    Notification::assertSentTo($admin, LoginOtpNotification::class);

    $code = '123456';
    Cache::put(
        'login_otp:admin:'.hash('sha256', Str::lower($admin->email)),
        ['hash' => Hash::make($code), 'attempts' => 0],
        now()->addMinutes(5),
    );

    $response = $this->post(route('admin.login.otp.verify'), [
        'identifier' => $admin->email,
        'code' => $code,
    ]);

    $this->assertAuthenticatedAs($admin, 'admin');
    $response->assertRedirect(route('admin.dashboard', absolute: false));
});

test('user cannot verify otp with invalid code', function () {
    if (! \Illuminate\Support\Facades\Route::has('login')) {
        $this->markTestSkipped('User auth routes not registered.');
    }

    $user = User::factory()->create();

    $response = $this->from(route('login'))->post(route('login.otp.verify'), [
        'identifier' => $user->email,
        'code' => '000000',
    ]);

    $this->assertGuest('web');
    $response->assertSessionHasErrors('code');
});

test('otp send returns generic success even when account does not exist', function () {
    Notification::fake();
    config(['otp.reveal_missing_account' => false]);

    $response = $this->post(route('admin.login.otp.send'), [
        'identifier' => 'missing@example.com',
    ]);

    $response->assertRedirect();
    Notification::assertNothingSent();
});

test('otp send returns validation error when account does not exist and reveal is enabled', function () {
    Notification::fake();
    config(['otp.reveal_missing_account' => true]);

    $response = $this->from(route('admin.login'))->post(route('admin.login.otp.send'), [
        'identifier' => 'missing@example.com',
    ]);

    $response->assertSessionHasErrors('identifier');
    Notification::assertNothingSent();
});

test('otp send returns direct success message when account exists and reveal is enabled', function () {
    Notification::fake();
    config([
        'otp.reveal_missing_account' => true,
        'mail.send_mail' => 1,
        'sms.enabled' => 0,
        'whatsapp.send_msg' => 0,
    ]);

    $admin = Admin::factory()->create();

    $response = $this->post(route('admin.login.otp.send'), [
        'identifier' => $admin->email,
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'A login code has been sent on email.');
    Notification::assertSentTo($admin, LoginOtpNotification::class);
});

test('otp send success message lists multiple channels when reveal is enabled', function () {
    Notification::fake();
    config([
        'otp.reveal_missing_account' => true,
        'mail.send_mail' => 1,
        'sms.enabled' => 1,
        'whatsapp.send_msg' => 0,
    ]);

    $admin = Admin::factory()->create([
        'phone' => '9876543210',
    ]);

    $response = $this->post(route('admin.login.otp.send'), [
        'identifier' => $admin->email,
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('success', 'A login code has been sent on email and SMS.');
    Notification::assertSentTo($admin, LoginOtpNotification::class);
});

test('otp login is enabled when at least one channel is configured', function () {
    config(['sms.enabled' => 1, 'mail.send_mail' => 0, 'whatsapp.send_msg' => 0]);

    expect(app(OtpLoginService::class)->otpLoginEnabled())->toBeTrue();
});

test('otp sends to all enabled channels for user', function () {
    Notification::fake();
    config(['mail.send_mail' => 1, 'sms.enabled' => 1, 'whatsapp.send_msg' => 1]);

    $admin = Admin::factory()->create([
        'phone' => '9876543210',
    ]);

    $this->post(route('admin.login.otp.send'), [
        'identifier' => $admin->email,
    ])->assertRedirect();

    Notification::assertSentTo($admin, LoginOtpNotification::class, function (LoginOtpNotification $notification, array $channels) {
        sort($channels);

        return $channels === ['mail', 'sms', 'whatsapp'];
    });
});

test('otp send is rate limited', function () {
    Notification::fake();
    config(['mail.send_mail' => 1, 'sms.enabled' => 0, 'whatsapp.send_msg' => 0]);

    $admin = Admin::factory()->create();

    $this->post(route('admin.login.otp.send'), [
        'identifier' => $admin->email,
    ])->assertRedirect();

    $response = $this->from(route('admin.login'))->post(route('admin.login.otp.send'), [
        'identifier' => $admin->email,
    ]);

    $response->assertSessionHasErrors('identifier');
});

test('otp send normalizes email and phone identifiers before lookup', function () {
    Notification::fake();
    config(['mail.send_mail' => 1, 'sms.enabled' => 0, 'whatsapp.send_msg' => 0]);

    $admin = Admin::factory()->create([
        'phone' => '07979851485',
    ]);

    $this->post(route('admin.login.otp.send'), [
        'identifier' => '  '.strtoupper($admin->email).'  ',
    ])->assertRedirect();

    Notification::assertSentTo($admin, LoginOtpNotification::class);

    Notification::fake();

    $this->post(route('admin.login.otp.send'), [
        'identifier' => '7979851485',
    ])->assertRedirect();

    Notification::assertSentTo($admin, LoginOtpNotification::class);
});

test('otp send in blade mode shows the verify step after redirect', function () {
    Notification::fake();
    config([
        'app.render_type' => 'blade',
        'mail.send_mail' => 1,
        'sms.enabled' => 0,
        'whatsapp.send_msg' => 0,
    ]);

    $admin = Admin::factory()->create();

    $this->from(route('admin.login'))
        ->followingRedirects()
        ->post(route('admin.login.otp.send'), [
            'identifier' => $admin->email,
        ])
        ->assertOk()
        ->assertSee('Enter the login code sent to')
        ->assertSee($admin->email)
        ->assertSee('Verify and log in');
});

test('otp send in blade mode renders correctly', function () {
    Notification::fake();
    config([
        'app.render_type' => 'blade',
        'mail.send_mail' => 1,
        'sms.enabled' => 0,
        'whatsapp.send_msg' => 0,
    ]);

    $admin = Admin::factory()->create();

    $this->from(route('admin.login'))
        ->followingRedirects()
        ->post(route('admin.login.otp.send'), [
            'identifier' => $admin->email,
        ])
        ->assertOk()
        ->assertSee('Enter the login code sent to')
        ->assertSee($admin->email)
        ->assertSee('Verify and log in');
});

test('blade login shares the email value between password and otp modes', function () {
    config([
        'app.render_type' => 'blade',
        'mail.send_mail' => 1,
    ]);

    $this->get(route('admin.login'))
        ->assertOk()
        ->assertSee('x-model="login"', false)
        ->assertSee('switchToOtp()', false)
        ->assertSee('id="otp-identifier"', false);
});

test('otp send request does not accept channel from client', function () {
    Notification::fake();

    $admin = Admin::factory()->create([
        'phone' => '9876543210',
    ]);

    config(['mail.send_mail' => 1, 'sms.enabled' => 1, 'whatsapp.send_msg' => 0]);

    $this->post(route('admin.login.otp.send'), [
        'identifier' => $admin->email,
        'channel' => 'sms',
    ])->assertRedirect();

    Notification::assertSentTo($admin, LoginOtpNotification::class, function (LoginOtpNotification $notification, array $channels) {
        sort($channels);

        return $channels === ['mail', 'sms'];
    });
});
