<?php

use App\Models\Auth\User;
use Illuminate\Support\Str;

beforeEach(function () {
    skipUnlessNamedRoute('login');
    skipUnlessNamedRoute('notification.index');

    $this->user = User::factory()->create();
});

test('guests are redirected from notifications', function () {
    $this->get(route('notification.index'))
        ->assertRedirect(route('login'));
});

test('user can view notifications', function () {
    $this->withoutVite();

    $this->actingAs($this->user)
        ->get(route('notification.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('common/user/notification/index'));
});

test('unread notifications are shared to the user header', function () {
    $this->withoutVite();
    skipUnlessNamedRoute('notification.show');

    $notification = $this->user->notifications()->create([
        'id' => (string) Str::uuid(),
        'type' => 'test',
        'data' => [
            'type' => 'order_approved',
            'title' => 'Your order has been approved',
        ],
        'read_at' => null,
    ]);

    $this->actingAs($this->user)
        ->get(route('notification.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('auth.unread_notifications_count', 1)
            ->where('auth.unread_notifications.0.data.title', 'Your order has been approved')
            ->where('auth.unread_notifications.0.href', route('notification.show', $notification->id)));
});

test('user notification index page renders in blade', function () {
    config(['app.render_type' => 'blade']);

    $this->actingAs($this->user)
        ->get(route('notification.index'))
        ->assertOk()
        ->assertSee('All Notifications');
});

test('logged in user sees the notification bell on the guest header in blade', function () {
    $this->actingAs($this->user);

    $this->blade('@include("themes.guest_default.app.header.cta-buttons")')
        ->assertSee('aria-label="Notifications"', false);
});

test('guests do not see the notification bell on the guest header in blade', function () {
    $this->blade('@include("themes.guest_default.app.header.cta-buttons")')
        ->assertDontSee('aria-label="Notifications"', false);
});

test('user can open notification links from legacy url payload', function () {
    $notification = $this->user->notifications()->create([
        'id' => (string) Str::uuid(),
        'type' => 'test',
        'data' => ['url' => '/dashboard'],
        'read_at' => null,
    ]);

    $this->actingAs($this->user)
        ->get(route('notification.show', $notification->id))
        ->assertRedirect('/dashboard');
});

test('user can open notification links from screen and params payload', function () {
    $notification = $this->user->notifications()->create([
        'id' => (string) Str::uuid(),
        'type' => 'test',
        'data' => [
            'type' => 'contact_form',
            'title' => 'Thank you for contacting us',
            'screen' => 'dashboard',
            'params' => [],
        ],
        'read_at' => null,
    ]);

    $this->actingAs($this->user)
        ->get(route('notification.show', $notification->id))
        ->assertRedirect(route('dashboard'));
});

test('user can mark all notifications as read', function () {
    $this->user->notifications()->create([
        'id' => (string) Str::uuid(),
        'type' => 'test',
        'data' => ['title' => 'Unread'],
        'read_at' => null,
    ]);

    $this->actingAs($this->user)
        ->post(route('notification.mark-all-read'))
        ->assertRedirect(route('notification.index'));

    expect($this->user->fresh()->unreadNotifications)->toHaveCount(0);
});
