<?php

namespace App\Http\Middleware;

use App\Support\EmailVerification;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireEmailVerificationSubfeature
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        abort_unless(EmailVerification::enabledFor($role), 403);

        return $next($request);
    }
}
