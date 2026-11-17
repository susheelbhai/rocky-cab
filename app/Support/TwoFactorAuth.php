<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

final class TwoFactorAuth
{
    /**
     * @return list<string>
     */
    public static function roles(): array
    {
        return ['user', 'admin', 'partner', 'dealer', 'distributor', 'technician'];
    }

    public static function enabledFor(string $role): bool
    {
        return (bool) config("subfeatures_auth.two_factor.{$role}", false);
    }

    public static function enabledForAny(): bool
    {
        foreach (self::roles() as $role) {
            if (self::enabledFor($role)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array<string, bool>
     */
    public static function flags(): array
    {
        $flags = [];

        foreach (self::roles() as $role) {
            $flags[$role] = self::enabledFor($role);
        }

        return $flags;
    }

    public static function requiresChallenge(?object $user, string $role): bool
    {
        if ($user === null || ! self::enabledFor($role)) {
            return false;
        }

        return method_exists($user, 'hasEnabledTwoFactorAuthentication')
            && $user->hasEnabledTwoFactorAuthentication();
    }

    public static function challengeRouteName(string $role): string
    {
        return self::prefixedName($role, 'two-factor.login');
    }

    public static function loginRouteName(string $role): string
    {
        return $role === 'user' ? 'login' : "{$role}.login";
    }

    public static function showRouteName(string $role): string
    {
        return self::prefixedName($role, 'two-factor.show');
    }

    public static function prefixedName(string $role, string $name): string
    {
        return $role === 'user' ? $name : "{$role}.{$name}";
    }

    public static function modelClass(string $role): ?string
    {
        return match ($role) {
            'user' => 'App\\Models\\Auth\\User',
            'admin' => 'App\\Models\\Auth\\Admin',
            'partner' => 'App\\Models\\Auth\\Partner',
            'dealer' => 'App\\Models\\Auth\\Dealer',
            'distributor' => 'App\\Models\\Auth\\Distributor',
            'technician' => 'App\\Models\\Auth\\Technician',
            default => null,
        };
    }

    public static function reset(object $user): void
    {
        app(\Laravel\Fortify\Actions\DisableTwoFactorAuthentication::class)($user);
    }

    public static function webChallengeRoutes(string $role): void
    {
        Route::get('two-factor-challenge', ['App\Http\Controllers\Auth\TwoFactorChallengeController', 'create'])
            ->defaults('two_factor_role', $role)
            ->name('two-factor.login');

        Route::post('two-factor-challenge', ['App\Http\Controllers\Auth\TwoFactorChallengeController', 'store'])
            ->middleware('throttle:two-factor')
            ->defaults('two_factor_role', $role)
            ->name('two-factor.login.store');
    }

    public static function apiChallengeRoutes(string $role): void
    {
        Route::post('two-factor-challenge', ['App\Http\Controllers\Auth\TwoFactorChallengeController', 'store'])
            ->middleware('throttle:two-factor')
            ->defaults('two_factor_role', $role)
            ->name('two-factor.login.store');
    }

    public static function webSettingsRoutes(string $role): void
    {
        self::settingsRoutes($role);
    }

    public static function apiSettingsRoutes(string $role): void
    {
        self::settingsRoutes($role);
    }

    private static function settingsRoutes(string $role): void
    {
        $controller = 'App\Http\Controllers\Dashboard\TwoFactorAuthenticationController';
        $guard = $role === 'user' ? 'web' : $role;

        Route::get('settings/two-factor', [$controller, 'show'])
            ->defaults('two_factor_role', $role)
            ->defaults('two_factor_guard', $guard)
            ->name('two-factor.show');

        Route::post('settings/two-factor', [$controller, 'store'])
            ->defaults('two_factor_role', $role)
            ->defaults('two_factor_guard', $guard)
            ->name('two-factor.enable');

        Route::post('settings/two-factor/confirm', [$controller, 'confirm'])
            ->defaults('two_factor_role', $role)
            ->defaults('two_factor_guard', $guard)
            ->name('two-factor.confirm');

        Route::delete('settings/two-factor', [$controller, 'destroy'])
            ->defaults('two_factor_role', $role)
            ->defaults('two_factor_guard', $guard)
            ->name('two-factor.disable');

        Route::get('settings/two-factor/qr-code', [$controller, 'qrCode'])
            ->defaults('two_factor_role', $role)
            ->defaults('two_factor_guard', $guard)
            ->name('two-factor.qr-code');

        Route::get('settings/two-factor/secret-key', [$controller, 'secretKey'])
            ->defaults('two_factor_role', $role)
            ->defaults('two_factor_guard', $guard)
            ->name('two-factor.secret-key');

        Route::get('settings/two-factor/recovery-codes', [$controller, 'recoveryCodes'])
            ->defaults('two_factor_role', $role)
            ->defaults('two_factor_guard', $guard)
            ->name('two-factor.recovery-codes');

        Route::post('settings/two-factor/recovery-codes', [$controller, 'regenerateRecoveryCodes'])
            ->defaults('two_factor_role', $role)
            ->defaults('two_factor_guard', $guard)
            ->name('two-factor.regenerate-recovery-codes');
    }
}
