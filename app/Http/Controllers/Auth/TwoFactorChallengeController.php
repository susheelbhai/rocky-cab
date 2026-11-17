<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\TwoFactorChallengeRequest;
use App\Services\Auth\TwoFactorLoginService;
use App\Support\TwoFactorAuth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Inertia\Response;

class TwoFactorChallengeController extends Controller
{
    public function create(Request $request, TwoFactorLoginService $loginService): Response|RedirectResponse|View|JsonResponse
    {
        $role = $this->role($request);

        abort_unless(TwoFactorAuth::enabledFor($role), 404);

        if (! $loginService->hasChallengedUser($request, $role)) {
            return redirect()->route(TwoFactorAuth::loginRouteName($role));
        }

        return $this->render('auth/two-factor-challenge', [
            'submitUrl' => route(TwoFactorAuth::prefixedName($role, 'two-factor.login.store')),
            'loginUrl' => route(TwoFactorAuth::loginRouteName($role)),
        ]);
    }

    public function store(TwoFactorChallengeRequest $request, TwoFactorLoginService $loginService): RedirectResponse|JsonResponse
    {
        $role = $this->role($request);

        abort_unless(TwoFactorAuth::enabledFor($role), 404);

        return $loginService->complete($request, $role);
    }

    private function role(Request $request): string
    {
        return (string) $request->route('two_factor_role', 'user');
    }
}
