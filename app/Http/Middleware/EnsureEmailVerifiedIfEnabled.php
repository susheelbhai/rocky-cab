<?php

namespace App\Http\Middleware;

use App\Support\EmailVerification;
use Closure;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailVerifiedIfEnabled
{
    /**
     * @return list<string>
     */
    private static function exemptRouteSuffixes(): array
    {
        return [
            'verification.notice',
            'verification.verify',
            'verification.send',
            'logout',
            'profile.show',
            'profile.edit',
            'profile.update',
            'application.status',
        ];
    }

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, ?string $role = null): Response
    {
        if ($role !== null && ! EmailVerification::enabledFor($role)) {
            return $next($request);
        }

        $guard = $role !== null ? $this->resolveGuard($role) : null;

        $user = $guard !== null
            ? ($request->user($guard) ?? $request->user())
            : $request->user();

        if ($user === null) {
            return $next($request);
        }

        if (! EmailVerification::enabledForUser($user)) {
            return $next($request);
        }

        if (! $user instanceof MustVerifyEmail || $user->hasVerifiedEmail()) {
            return $next($request);
        }

        if ($this->isExempt($request)) {
            return $next($request);
        }

        $role ??= method_exists($user, 'authRole')
            ? $user->authRole()
            : strtolower(class_basename($user));

        if ($request->expectsJson() || $request->is('api/*') || $request->is('api')) {
            abort(403, 'Your email address is not verified.');
        }

        return Redirect::guest(URL::route(EmailVerification::noticeRouteName($role)));
    }

    /**
     * Map a role name to the corresponding auth guard name.
     * The 'user' role uses the 'web' guard; other roles have matching guard names.
     */
    private function resolveGuard(string $role): string
    {
        return match ($role) {
            'user' => 'web',
            'sanctum' => 'sanctum',
            default => $role,
        };
    }

    private function isExempt(Request $request): bool
    {
        $name = $request->route()?->getName();

        if (! is_string($name) || $name === '') {
            return false;
        }

        foreach (self::exemptRouteSuffixes() as $suffix) {
            if ($name === $suffix || Str::endsWith($name, '.'.$suffix)) {
                return true;
            }
        }

        return false;
    }
}
