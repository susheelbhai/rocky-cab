<?php

namespace App\Http\Controllers\Auth\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Auth\User;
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
        return 'user';
    }

    protected function otpGuard(): string
    {
        return 'web';
    }

    protected function otpUserModel(): string
    {
        return User::class;
    }

    protected function otpRedirectRoute(): string
    {
        return 'intended:dashboard';
    }

    protected function otpSendRouteName(): string
    {
        return 'login.otp.send';
    }

    protected function otpVerifyRouteName(): string
    {
        return 'login.otp.verify';
    }

    public function create(Request $request)
    {
        $socialData = collect(config('services.supportedSocialProviders.user'))->map(function ($item, $key) {
            return [
                $key => [
                    'driver' => $item['driver'],
                    'href' => route('social.login', $key),
                ],
            ];
        })->values();

        return $this->render('auth/user/login', [
            'submitUrl' => route('login'),
            'canResetPassword' => Route::has('password.request'),
            'status' => $this->sessionStatus($request),
            'socialData' => $socialData,
            'forgotPasswordRoute' => 'password.request',
            ...$this->otpLoginViewData(),
        ]);
    }

    public function store(LoginRequest $request): RedirectResponse|JsonResponse
    {
        $user = User::whereEmail($request['login'])
            ->orWhere('phone', $request['login'])
            ->first();

        $request->ensureCredentials($user);

        if (! $this->isApiRequest()) {
            $request->session()->put('_pre_login_session_id', $request->session()->getId());
        }

        return $this->respondAfterVerifiedCredentials(
            $request,
            $user,
            'web',
            'user',
            'intended:dashboard',
        );
    }

    public function destroy(Request $request): RedirectResponse|JsonResponse
    {
        if ($this->isApiRequest()) {
            return $this->revokeApiToken($request);
        }

        Auth::guard('web')->logout();
        $request->session()->forget(Auth::guard('web')->getName());
        $request->session()->regenerateToken();

        return $this->respond('url:/', '');
    }
}
