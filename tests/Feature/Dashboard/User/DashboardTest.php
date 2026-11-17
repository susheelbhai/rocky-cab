<?php

use App\Models\Auth\User;
use App\Models\Dashboard\Setting;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    if (! Route::has('login')) {
        $this->markTestSkipped('User auth routes not registered.');
    }
});

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('authenticated user dashboard uses the sidebar layout', function () {
    config(['app.render_type' => 'blade']);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('bg-sidebar', false)
        ->assertSee('Welcome back');
});

test('public pages keep the guest header layout when the user is logged in', function () {
    config(['app.render_type' => 'blade']);

    Setting::unguarded(fn () => Setting::create(['id' => 1]));

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('faq'))
        ->assertOk()
        ->assertDontSee('bg-sidebar', false);
});

test('two factor menu item is hidden when the user subfeature is off', function () {
    config([
        'app.render_type' => 'blade',
        'subfeatures_auth.two_factor.user' => false,
    ]);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee('Two-Factor Auth');
});

test('two factor menu item is shown when the user subfeature is on', function () {
    config([
        'app.render_type' => 'blade',
        'subfeatures_auth.two_factor.user' => true,
    ]);

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Two-Factor Auth');
});
