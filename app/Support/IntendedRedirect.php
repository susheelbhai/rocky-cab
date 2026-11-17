<?php

namespace App\Support;

use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use Throwable;

/**
 * Role-safe replacement for redirect()->intended().
 *
 * The session's `url.intended` is shared by every guard, so a URL saved while a
 * guest hit a partner page would otherwise be honoured after a user login. This
 * only follows the intended URL when it is public or protected by one of the
 * guards that protect the fallback route; otherwise it redirects to the fallback.
 */
class IntendedRedirect
{
    /**
     * @param  array<int|string, mixed>|string|int|null  $routeParams
     */
    public static function to(string $fallbackRoute, array|string|int|null $routeParams = null): RedirectResponse
    {
        $fallbackUrl = route($fallbackRoute, $routeParams ?? [], absolute: false);
        $intendedUrl = session()->pull('url.intended');

        if (! is_string($intendedUrl) || $intendedUrl === '') {
            return redirect()->to($fallbackUrl);
        }

        $router = app(Router::class);
        $fallback = $router->getRoutes()->getByName($fallbackRoute);

        try {
            $intended = $router->getRoutes()->match(Request::create($intendedUrl, 'GET'));
        } catch (Throwable) {
            return redirect()->to($fallbackUrl);
        }

        $intendedGuards = self::authGuards($router, $intended);

        if ($intendedGuards === []) {
            return redirect()->to($intendedUrl);
        }

        $fallbackGuards = $fallback ? self::authGuards($router, $fallback) : [];

        if (array_intersect($intendedGuards, $fallbackGuards) === []) {
            return redirect()->to($fallbackUrl);
        }

        return redirect()->to($intendedUrl);
    }

    /**
     * Guards required by the route's Authenticate middleware.
     *
     * @return array<int, string>
     */
    private static function authGuards(Router $router, Route $route): array
    {
        $guards = [];

        foreach ($router->gatherRouteMiddleware($route) as $middleware) {
            if (! is_string($middleware)) {
                continue;
            }

            [$class, $parameters] = array_pad(explode(':', $middleware, 2), 2, null);

            if (! is_a($class, Authenticate::class, true)) {
                continue;
            }

            $guards = [
                ...$guards,
                ...($parameters ? explode(',', $parameters) : [(string) config('auth.defaults.guard')]),
            ];
        }

        return array_values(array_unique($guards));
    }
}
