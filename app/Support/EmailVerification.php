<?php

namespace App\Support;

use App\Http\Middleware\EnsureEmailVerifiedIfEnabled;
use App\Http\Middleware\RequireEmailVerificationSubfeature;
use Illuminate\Support\Facades\Route;

final class EmailVerification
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
        return (bool) config("subfeatures_auth.email_verification.{$role}", false);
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

    public static function enabledForUser(?object $user): bool
    {
        if ($user === null) {
            return false;
        }

        $role = method_exists($user, 'authRole')
            ? $user->authRole()
            : strtolower(class_basename($user));

        return self::enabledFor($role);
    }

    public static function noticeRouteName(string $role): string
    {
        return $role === 'user' ? 'verification.notice' : "{$role}.verification.notice";
    }

    public static function verifiedMiddleware(string $role): string
    {
        return EnsureEmailVerifiedIfEnabled::class.':'.$role;
    }

    public static function webRoutes(string $role): void
    {
        $namespace = self::controllerNamespace($role);
        $middleware = [RequireEmailVerificationSubfeature::class.':'.$role];

        Route::get('verify-email', [$namespace.'EmailVerificationPromptController', '__invoke'])
            ->middleware($middleware)
            ->name('verification.notice');

        Route::get('verify-email/{id}/{hash}', [$namespace.'VerifyEmailController', '__invoke'])
            ->middleware(['signed', 'throttle:6,1', ...$middleware])
            ->name('verification.verify');

        Route::post('email/verification-notification', [$namespace.'EmailVerificationNotificationController', 'store'])
            ->middleware(['throttle:6,1', ...$middleware])
            ->name('verification.send');
    }

    public static function apiRoutes(string $role): void
    {
        $namespace = self::controllerNamespace($role);

        Route::post('email/verification-notification', [$namespace.'EmailVerificationNotificationController', 'store'])
            ->middleware(['throttle:6,1', RequireEmailVerificationSubfeature::class.':'.$role])
            ->name('verification.send');
    }

    private static function controllerNamespace(string $role): string
    {
        $class = match ($role) {
            'user' => 'User',
            'admin' => 'Admin',
            'partner' => 'Partner',
            'dealer' => 'Dealer',
            'distributor' => 'Distributor',
            'technician' => 'Technician',
            default => 'User',
        };

        return 'App\\Http\\Controllers\\Auth\\'.$class.'\\';
    }
}
