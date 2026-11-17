<?php

namespace App\Http\Controllers\Auth\Partner;

use App\Http\Controllers\Controller;
use App\Models\Auth\Partner;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    protected $supportedProviders;

    public function __construct()
    {
        $this->supportedProviders = config('services.supportedSocialProviders.partner');
        foreach ($this->supportedProviders as $provider => $data) {
            $driver = $data['driver'];
            $redirectRoute = route('partner.social.callback', $provider);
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
            $partner = Partner::where('email', $socialUser->getEmail())->first();

            if ($partner) {
                // Partner exists, log them in
                Auth::guard('partner')->login($partner);
                request()->session()->regenerate();
            } else {
                return $this->respond('partner.login', 'No partner account is linked to this '.ucfirst($provider).' email. Please contact support.', [], 200, 'error');
            }

            return $this->respond('intended:partner.dashboard', '');
        } catch (\Exception $e) {
            $providerName = ucfirst($provider);

            return $this->respond('partner.login', "Unable to login with {$providerName}.", [], 200, 'error');
        }
    }
}
