<?php

namespace App\Http\Controllers\Auth\User;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    protected $supportedProviders;

    public function __construct()
    {
        $this->supportedProviders = config('services.supportedSocialProviders.user');
        foreach ($this->supportedProviders as $provider => $data) {
            $driver = $data['driver'];
            $redirectRoute = route('social.callback', $provider);
            Config::set("services.{$driver}.redirect", $redirectRoute);
        }
    }

    public function redirectToProvider($provider)
    {
        if (! array_key_exists($provider, $this->supportedProviders)) {
            abort(404);
        }

        $driver = $this->supportedProviders[$provider]['driver'];

        return Socialite::driver($driver)->redirect();
    }

    public function handleProviderCallback($provider)
    {
        if (! array_key_exists($provider, $this->supportedProviders)) {
            abort(404);
        }
        try {
            $driver = $this->supportedProviders[$provider]['driver'];
            $socialUser = Socialite::driver($driver)->user();
            $user = User::where('email', $socialUser->getEmail())->first();

            if (! $user) {
                if (! config('services.socialAutoRegister.user', false)) {
                    return $this->respond('login', 'No account is registered with this '.ucfirst($provider).' email. Please sign up first.', [], 200, 'error');
                }

                $user = User::create([
                    'name' => $socialUser->getName() ?: $socialUser->getNickname() ?: 'User',
                    'email' => $socialUser->getEmail(),
                    "{$provider}_id" => $socialUser->getId(),
                    'avatar' => $socialUser->getAvatar(),
                    'password' => Hash::make(Str::random(32)),
                ]);

                // Provider already verified the email; not mass-assignable, set directly.
                $user->forceFill(['email_verified_at' => now()])->save();

                event(new Registered($user));
            }

            Auth::guard('web')->login($user);
            request()->session()->regenerate();

            return $this->respond('intended:user.dashboard', '');
        } catch (\Exception $e) {
            $providerName = ucfirst($provider);

            return $this->respond('login', "Unable to login with {$providerName}.", [], 200, 'error');
        }
    }
}
