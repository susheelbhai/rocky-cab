<?php

use App\Models\Auth\Admin;

test('admin profile page is displayed', function () {
    $admin = Admin::factory()->create();

    $this->actingAs($admin, 'admin')
        ->get(route('admin.profile.edit'))
        ->assertOk();
});

test('admin profile information can be updated', function () {
    $admin = Admin::factory()->create();

    $response = $this->actingAs($admin, 'admin')
        ->patch(route('admin.profile.update'), [
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.profile.edit'));

    $admin->refresh();

    expect($admin->name)->toBe('Admin User');
    expect($admin->email)->toBe('admin@example.com');
});

test('admin phone change within resend cooldown does not fail the profile update', function () {
    // Phone OTP requires a delivery channel; enable the SMS channel so the
    // change is deferred (pending) rather than applied directly.
    config()->set('sms.enabled', 1);
    config()->set('whatsapp.send_msg', 0);
    config()->set('mail.send_mail', 0);

    $admin = Admin::factory()->create(['phone' => '1111111111']);

    // First save: changes phone, sends OTP, arms the 60s per-field cooldown.
    $this->actingAs($admin, 'admin')
        ->patch(route('admin.profile.update'), [
            'name' => $admin->name,
            'email' => $admin->email,
            'phone' => '2222222222',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.profile.edit'));

    // Second save within the cooldown window used to throw a throttle
    // ValidationException and reject the whole update. It must now succeed
    // and keep the phone change pending.
    $this->actingAs($admin, 'admin')
        ->patch(route('admin.profile.update'), [
            'name' => $admin->name,
            'email' => $admin->email,
            'phone' => '2222222222',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.profile.edit'));

    $admin->refresh();

    // Phone is deferred until OTP confirmation, so the model keeps the old value.
    expect($admin->phone)->toBe('1111111111');

    // The change is still held as pending.
    $pending = app(\App\Services\Auth\ContactChangeOtpService::class)
        ->pending('admin', (int) $admin->id);

    expect($pending)->toHaveKey('phone');
    expect($pending['phone'])->toBe('2222222222');
});
