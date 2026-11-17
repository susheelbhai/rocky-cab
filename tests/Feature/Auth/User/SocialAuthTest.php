<?php

use App\Models\Auth\User;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;

beforeEach(function () {
    if (! Route::has('login')) {
        $this->markTestSkipped('User auth routes not registered.');
    }
});

function fakeGoogleUser(string $email, string $name = 'Social User'): SocialiteUser
{
    $socialUser = new SocialiteUser;
    $socialUser->map([
        'id' => 'provider-id-123',
        'name' => $name,
        'nickname' => null,
        'email' => $email,
        'avatar' => 'https://example.com/avatar.png',
    ]);

    $provider = Mockery::mock('Laravel\Socialite\Contracts\Provider');
    $provider->shouldReceive('user')->andReturn($socialUser);
    Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

    return $socialUser;
}

test('user social auth routes reject invalid providers', function () {
    $this->get('/auth/invalid')->assertNotFound();
    $this->get('/auth/invalid/callback')->assertNotFound();
});

test('user login blade screen renders social providers', function () {
    config([
        'app.render_type' => 'blade',
        'services.supportedSocialProviders.user' => [
            'google' => ['driver' => 'google'],
        ],
    ]);

    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Continue with Google')
        ->assertSee(route('social.login', 'google'), false);
});

test('user social callback rejects unregistered email when auto-register is off', function () {
    config([
        'services.supportedSocialProviders.user' => [
            'google' => ['driver' => 'google'],
        ],
        'services.socialAutoRegister.user' => false,
    ]);

    fakeGoogleUser('new@example.com');

    $this->get(route('social.callback', 'google'))
        ->assertRedirectToRoute('login');

    expect(User::where('email', 'new@example.com')->exists())->toBeFalse();
});

test('user social callback auto-registers and logs in when auto-register is on', function () {
    config([
        'services.supportedSocialProviders.user' => [
            'google' => ['driver' => 'google'],
        ],
        'services.socialAutoRegister.user' => true,
    ]);

    fakeGoogleUser('auto@example.com', 'Auto User');

    $this->get(route('social.callback', 'google'))
        ->assertRedirect();

    $user = User::where('email', 'auto@example.com')->first();

    expect($user)->not->toBeNull();
    expect($user->name)->toBe('Auto User');
    expect($user->google_id)->toBe('provider-id-123');
    expect($user->avatar)->toBe('https://example.com/avatar.png');
    expect($user->email_verified_at)->not->toBeNull();
    expect(auth('web')->check())->toBeTrue();
});
