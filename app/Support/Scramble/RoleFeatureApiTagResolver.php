<?php

namespace App\Support\Scramble;

use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\RouteInfo;
use Illuminate\Support\Str;

class RoleFeatureApiTagResolver
{
    /**
     * @var list<string>
     */
    private const ROLES = [
        'admin',
        'user',
        'partner',
    ];

    /**
     * @var array<string, int>
     */
    private const ROLE_WEIGHTS = [
        'admin' => 10,
        'user' => 20,
        'partner' => 30,
    ];

    /**
     * @var array<string, int>
     */
    private const FEATURE_WEIGHTS = [
        'auth' => 10,
        'dashboard' => 20,
        'webpages' => 30,
        'blog' => 40,
        'product' => 50,
        'service' => 60,
        'project' => 65,
        'common' => 900,
    ];

    /**
     * @var array<string, string>
     */
    private const FEATURE_DISPLAY_NAMES = [
        'auth' => 'Auth',
        'dashboard' => 'Dashboard',
        'webpages' => 'Webpages',
        'blog' => 'Blog',
        'product' => 'Product',
        'service' => 'Service',
        'project' => 'Project',
        'common' => 'Common',
    ];

    /**
     * @return string[]
     */
    public static function resolve(RouteInfo $routeInfo, Operation $operation): array
    {
        $role = self::detectRole($routeInfo);

        if ($role === null) {
            return [self::fallbackTag($routeInfo)];
        }

        $feature = self::detectFeature($routeInfo, $role);
        $tag = "{$role}.{$feature}";

        $operation->setAttribute(
            'groupWeight',
            (self::ROLE_WEIGHTS[$role] * 1000) + (self::FEATURE_WEIGHTS[$feature] ?? 999),
        );

        return [$tag];
    }

    private static function detectRole(RouteInfo $routeInfo): ?string
    {
        $route = $routeInfo->route;

        $defaultRole = $route->defaults['role'] ?? null;
        if (is_string($defaultRole) && in_array($defaultRole, self::ROLES, true)) {
            return $defaultRole;
        }

        $name = $route->getName() ?? '';
        if (preg_match('/^api\.(admin|user|partner)\./', $name, $matches)) {
            return $matches[1];
        }

        $uri = preg_replace('#^api/(v\d+/)?#', '', $route->uri()) ?? $route->uri();
        $firstSegment = explode('/', $uri)[0] ?? '';

        if (in_array($firstSegment, self::ROLES, true)) {
            return $firstSegment;
        }

        if (str_starts_with($name, 'api.')) {
            return 'user';
        }

        $roleFromController = self::detectRoleFromController($routeInfo->className());
        if ($roleFromController !== null) {
            return $roleFromController;
        }

        return null;
    }

    private static function detectRoleFromController(?string $className): ?string
    {
        if (! is_string($className)) {
            return null;
        }

        if (! preg_match('#^App\\\\Http\\\\Controllers\\\\(?:[^\\\\]+\\\\)?(Admin|User|Partner)\\\\#', $className, $matches)) {
            return null;
        }

        return strtolower($matches[1]);
    }

    private static function detectFeature(RouteInfo $routeInfo, string $role): string
    {
        $className = $routeInfo->className();

        if (is_string($className) && preg_match('#^App\\\\Http\\\\Controllers\\\\([^\\\\]+)\\\\#', $className, $matches)) {
            $feature = self::normalizeFeatureKey($matches[1]);

            if ($feature !== 'mobileapi') {
                return $feature;
            }
        }

        $name = $routeInfo->route->getName() ?? '';

        if (preg_match("/^api\.{$role}\.([^.]+)\./", $name, $matches)) {
            return self::normalizeFeatureKey($matches[1]);
        }

        if (preg_match('/^api\.([^.]+)\./', $name, $matches) && ! in_array($matches[1], self::ROLES, true)) {
            return self::normalizeFeatureKey($matches[1]);
        }

        $uri = preg_replace('#^api/(v\d+/)?#', '', $routeInfo->route->uri()) ?? $routeInfo->route->uri();
        $segments = array_values(array_filter(explode('/', $uri)));

        if (($segments[0] ?? null) === $role) {
            array_shift($segments);
        }

        if (isset($segments[0]) && ! str_starts_with($segments[0], '{')) {
            return self::normalizeFeatureKey($segments[0]);
        }

        return 'common';
    }

    private static function normalizeFeatureKey(string $feature): string
    {
        return Str::of($feature)
            ->replace('_', '-')
            ->lower()
            ->toString();
    }

    public static function featureDisplayName(string $feature): string
    {
        return self::FEATURE_DISPLAY_NAMES[$feature]
            ?? Str::of($feature)->replace('-', ' ')->title()->toString();
    }

    public static function featureWeight(string $feature): int
    {
        return self::FEATURE_WEIGHTS[$feature] ?? 999;
    }

    public static function roleWeight(string $role): int
    {
        return self::ROLE_WEIGHTS[$role] ?? 999;
    }

    /**
     * @return array<string, int>
     */
    public static function roleWeights(): array
    {
        return self::ROLE_WEIGHTS;
    }

    public static function roleDisplayName(string $role): string
    {
        return Str::title($role);
    }

    private static function fallbackTag(RouteInfo $routeInfo): string
    {
        $role = self::detectRoleFromController($routeInfo->className()) ?? 'common';
        $feature = self::detectFeature($routeInfo, $role);

        return "{$role}.{$feature}";
    }
}
