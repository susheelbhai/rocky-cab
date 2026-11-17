<?php

namespace App\Http\Middleware;

use App\Support\ApiRoleEnforcer;
use Closure;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Contracts\Auth\Factory as Auth;

class Authenticate extends Middleware
{
    public function __construct(Auth $auth, private EnsureEmailVerifiedIfEnabled $ensureEmailVerified)
    {
        parent::__construct($auth);
    }

    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  array<int, string>  $guards
     */
    public function handle($request, Closure $next, ...$guards)
    {
        $this->authenticate($request, $guards);

        $role = $guards[0] ?? null;

        // For Sanctum API requests, resolve the actual user role from the path
        // since 'sanctum' is not a valid email verification role.
        if ($role === 'sanctum' && $request->is('api/*')) {
            $role = ApiRoleEnforcer::resolveApiRoleFromPath($request->path());
        }

        return $this->ensureEmailVerified->handle($request, $next, $role);
    }

    /**
     * @param  array<int, string>  $guards
     */
    protected function authenticate($request, array $guards): void
    {
        parent::authenticate($request, $guards);

        if (! $request->is('api/*') && ! $request->is('api')) {
            return;
        }

        $user = $request->user();

        if ($user === null) {
            return;
        }

        $apiRole = ApiRoleEnforcer::resolveApiRoleFromPath($request->path());

        if ($apiRole !== null) {
            ApiRoleEnforcer::enforce($user, $apiRole);
        }
    }
}
