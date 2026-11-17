<?php

namespace App\Support\Scramble;

use Dedoc\Scramble\Extensions\OperationExtension;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\RouteInfo;

class ApiAuthOperationExtension extends OperationExtension
{
    /**
     * @var array<string, array<string, string>>
     */
    private const SUMMARY_TEMPLATES = [
        'AuthenticatedSessionController' => [
            'store' => 'Authenticate %s and issue a Sanctum token',
            'destroy' => 'Revoke the current %s access token',
        ],
        'RegisteredUserController' => [
            'store' => 'Register %s account',
        ],
        'PasswordResetLinkController' => [
            'store' => 'Send a password reset link for %s accounts',
        ],
        'NewPasswordController' => [
            'store' => 'Reset %s password using the provided token',
        ],
    ];

    public function handle(Operation $operation, RouteInfo $routeInfo): void
    {
        $className = $routeInfo->className();

        if (! is_string($className) || ! str_starts_with($className, 'App\\Http\\Controllers\\Auth\\')) {
            return;
        }

        $shortName = class_basename($className);
        $method = $routeInfo->methodName();
        $template = self::SUMMARY_TEMPLATES[$shortName][$method] ?? null;

        if ($template === null) {
            return;
        }

        $role = $this->resolveRole($routeInfo, $className);

        if ($role === null) {
            return;
        }

        $operation->summary(sprintf($template, $this->rolePhrase($role)));
    }

    private function resolveRole(RouteInfo $routeInfo, string $className): ?string
    {
        if (preg_match('#App\\\\Http\\\\Controllers\\\\Auth\\\\([^\\\\]+)\\\\#', $className, $matches)) {
            return strtolower($matches[1]);
        }

        $name = $routeInfo->route->getName() ?? '';

        if (preg_match('/^api\.([^.]+)\./', $name, $matches)) {
            return $matches[1];
        }

        if (str_starts_with($name, 'api.')) {
            return 'user';
        }

        return null;
    }

    private function rolePhrase(string $role): string
    {
        return match ($role) {
            'admin' => 'an admin',
            'user' => 'a user',
            default => "a {$role}",
        };
    }
}
