<?php

namespace App\Support;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;

class ApiRoleEnforcer
{
    public static function enforce(Authenticatable $user, string $apiRole): void
    {
        if (! method_exists($user, 'currentAccessToken')) {
            return;
        }

        $token = $user->currentAccessToken();

        if ($token === null) {
            return;
        }

        if (! $user->tokenCan("role:{$apiRole}")) {
            throw new AuthorizationException('This token is not authorized for this role.');
        }

        $expectedModel = self::resolveModelClassForApiRole($apiRole);

        if ($expectedModel !== null && ! $user instanceof $expectedModel) {
            throw new AuthorizationException('This token is not authorized for this role.');
        }

        $roleGuard = self::resolveRoleGuardFromApiRole($apiRole);

        if ($roleGuard !== null) {
            Auth::guard($roleGuard)->setUser($user);
        }
    }

    public static function resolveApiRoleFromPath(string $path): ?string
    {
        $segments = explode('/', trim($path, '/'));

        if (count($segments) < 3 || $segments[0] !== 'api' || $segments[1] !== 'v1') {
            return null;
        }

        return match ($segments[2]) {
            'admin', 'user', 'partner' => $segments[2],
            default => null,
        };
    }

    public static function resolveRoleGuardFromApiRole(?string $apiRole): ?string
    {
        return match ($apiRole) {
            'admin' => 'admin',
            'user' => 'web',
            'partner' => 'partner',
            default => null,
        };
    }

    public static function resolveModelClassForApiRole(string $apiRole): ?string
    {
        $roleGuard = self::resolveRoleGuardFromApiRole($apiRole);

        if ($roleGuard === null) {
            return null;
        }

        $provider = config("auth.guards.{$roleGuard}.provider");

        if ($provider === null) {
            return null;
        }

        return config("auth.providers.{$provider}.model");
    }
}
