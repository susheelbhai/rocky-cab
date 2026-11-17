<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Support\EmailVerification;
use App\Support\TwoFactorAuth;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if (! class_exists(Fortify::class)) {
            return;
        }

        Fortify::ignoreRoutes();
    }

    public function boot(): void
    {
        Event::listen(Registered::class, SendEmailVerificationNotification::class);

        $this->configureTwoFactorFeature();
        $this->configureEmailVerificationFeature();
        $this->configureRateLimiting();

        if (! $this->shouldUseInertia()) {
            return;
        }

        $this->configureActions();
        $this->configureViews();
    }

    private function shouldUseInertia(): bool
    {
        $renderType = (string) config('app.render_type', 'blade');

        return $renderType === 'inertia'
            && class_exists(Inertia::class)
            && class_exists(Fortify::class);
    }

    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::createUsersUsing(CreateNewUser::class);
    }

    private function configureViews(): void
    {
        // Only configure Inertia views when using the Inertia stack.
        Fortify::loginView(fn (Request $request) => Inertia::render('auth/login', [
            'canResetPassword' => Features::enabled(Features::resetPasswords()),
            'canRegister' => Features::enabled(Features::registration()),
            'status' => $request->session()->get('status'),
        ]));

        Fortify::resetPasswordView(fn (Request $request) => Inertia::render('auth/reset-password', [
            'email' => $request->email,
            'token' => $request->route('token'),
        ]));

        Fortify::requestPasswordResetLinkView(fn (Request $request) => Inertia::render('auth/forgot-password', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::verifyEmailView(fn (Request $request) => Inertia::render('auth/verify-email', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::registerView(fn () => Inertia::render('auth/register'));
        Fortify::twoFactorChallengeView(fn () => Inertia::render('auth/two-factor-challenge'));
        Fortify::confirmPasswordView(fn () => Inertia::render('auth/confirm-password'));
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('two-factor', function (Request $request) {
            $key = $request->input('two_factor_token')
                ?: ($request->hasSession() ? $request->session()->get('login.id') : null)
                ?: $request->ip();

            return Limit::perMinute(5)->by((string) $key);
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });
    }

    private function configureTwoFactorFeature(): void
    {
        if (! TwoFactorAuth::enabledForAny()) {
            return;
        }

        Features::twoFactorAuthentication([
            'confirm' => true,
            'confirmPassword' => true,
        ]);

        $features = config('fortify.features', []);

        if (! in_array(Features::twoFactorAuthentication(), $features, true)) {
            $features[] = Features::twoFactorAuthentication();
            config(['fortify.features' => $features]);
        }
    }

    private function configureEmailVerificationFeature(): void
    {
        if (! EmailVerification::enabledForAny()) {
            return;
        }

        $features = config('fortify.features', []);

        if (in_array(Features::emailVerification(), $features, true)) {
            return;
        }

        $features[] = Features::emailVerification();

        config(['fortify.features' => $features]);
    }
}
