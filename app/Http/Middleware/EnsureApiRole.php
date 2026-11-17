<?php

namespace App\Http\Middleware;

use App\Support\ApiRoleEnforcer;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiRole
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if ($user !== null) {
            ApiRoleEnforcer::enforce($user, $role);
        }

        return $next($request);
    }
}
