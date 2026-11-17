<?php

namespace App\Traits;

use App\Services\Auth\TwoFactorLoginService;
use App\Support\TwoFactorAuth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

trait HandlesTwoFactorLogin
{
    protected function respondAfterVerifiedCredentials(
        Request $request,
        object $user,
        string $guard,
        string $role,
        string $redirectRoute,
    ): RedirectResponse|JsonResponse {
        if (TwoFactorAuth::requiresChallenge($user, $role)) {
            return app(TwoFactorLoginService::class)
                ->challengeResponse($request, $user, $role, $guard, $redirectRoute);
        }

        if ($this->isApiRequest()) {
            return $this->respondWithToken($user, $role);
        }

        Auth::guard($guard)->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->respond($redirectRoute, '');
    }
}
