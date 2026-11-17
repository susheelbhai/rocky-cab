<?php

namespace App\Http\Controllers\Auth\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auth\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    protected $supportedProviders;

    public function __construct()
    {
        $this->supportedProviders = config('services.supportedSocialProviders.admin');
        foreach ($this->supportedProviders as $provider => $data) {
            $driver = $data['driver'];
            $redirectRoute = route('admin.social.callback', $provider);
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
            $admin = Admin::where('email', $socialUser->getEmail())->first();

            if ($admin) {
                // Admin exists, log them in
                Auth::guard('admin')->login($admin);
                request()->session()->regenerate();
            } else {
                return $this->respond('admin.login', 'No admin account is linked to this '.ucfirst($provider).' email. Please contact your administrator.', [], 200, 'error');
            }

            return $this->respond('intended:admin.dashboard', '');
        } catch (\Exception $e) {
            $providerName = ucfirst($provider);

            return $this->respond('admin.login', "Unable to login with {$providerName}.", [], 200, 'error');
        }
    }
}
