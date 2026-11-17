<?php

namespace App\Http\Controllers\Auth\Partner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Auth\Partner;
use App\Traits\HandlesOtpAuthentication;
use App\Traits\HandlesTwoFactorLogin;
use App\Traits\IssuesApiAuthTokens;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class AuthenticatedSessionController extends Controller
{
    use HandlesOtpAuthentication, HandlesTwoFactorLogin, IssuesApiAuthTokens;

    protected function otpRole(): string
    {
        return 'partner';
    }

    protected function otpGuard(): string
    {
        return 'partner';
    }

    protected function otpUserModel(): string
    {
        return Partner::class;
    }

    protected function otpRedirectRoute(): string
    {
        return 'intended:partner.dashboard';
    }

    protected function otpSendRouteName(): string
    {
        return 'partner.login.otp.send';
    }

    protected function otpVerifyRouteName(): string
    {
        return 'partner.login.otp.verify';
    }

    public function create(Request $request)
    {
        $socialData = collect(config('services.supportedSocialProviders.partner'))->map(function ($item, $key) {
            return [
                $key => [
                    'driver' => $item['driver'],
                    'href' => route('partner.social.login', $key),
                ],
            ];
        })->values();

        return $this->render('auth/partner/login', [
            'submitUrl' => route('partner.login'),
            'canResetPassword' => Route::has('partner.password.request'),
            'status' => $this->sessionStatus($request),
            'socialData' => $socialData,
            'forgotPasswordRoute' => 'partner.password.request',
            ...$this->otpLoginViewData(),
        ]);
    }

    public function store(LoginRequest $request): RedirectResponse|JsonResponse
    {
        $user = Partner::whereEmail($request['login'])
            ->orWhere('phone', $request['login'])
            ->first();

        $request->ensureCredentials($user);

        return $this->respondAfterVerifiedCredentials(
            $request,
            $user,
            'partner',
            'partner',
            'intended:partner.dashboard',
        );
    }

    public function destroy(Request $request): RedirectResponse|JsonResponse
    {
        if ($this->isApiRequest()) {
            return $this->revokeApiToken($request);
        }

        Auth::guard('partner')->logout();
        $request->session()->forget(Auth::guard('partner')->getName());
        $request->session()->regenerateToken();

        return $this->respond('partner.login', '');
    }
}
