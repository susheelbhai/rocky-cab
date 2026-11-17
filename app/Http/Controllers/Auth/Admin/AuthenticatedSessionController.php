<?php

namespace App\Http\Controllers\Auth\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Auth\Admin;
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
        return 'admin';
    }

    protected function otpGuard(): string
    {
        return 'admin';
    }

    protected function otpUserModel(): string
    {
        return Admin::class;
    }

    protected function otpRedirectRoute(): string
    {
        return 'intended:admin.dashboard';
    }

    protected function otpSendRouteName(): string
    {
        return 'admin.login.otp.send';
    }

    protected function otpVerifyRouteName(): string
    {
        return 'admin.login.otp.verify';
    }

    public function create(Request $request)
    {
        $socialData = collect(config('services.supportedSocialProviders.admin'))->map(function ($item, $key) {
            return [
                $key => [
                    'driver' => $item['driver'],
                    'href' => route('admin.social.login', $key),
                ],
            ];
        })->values();

        return $this->render('auth/admin/login', [
            'submitUrl' => route('admin.login'),
            'canResetPassword' => Route::has('admin.password.request'),
            'status' => $this->sessionStatus($request),
            'socialData' => $socialData,
            'forgotPasswordRoute' => 'admin.password.request',
            ...$this->otpLoginViewData(),
        ]);
    }

    public function store(LoginRequest $request): RedirectResponse|JsonResponse
    {
        $user = Admin::whereEmail($request['login'])
            ->orWhere('phone', $request['login'])
            ->first();

        $request->ensureCredentials($user);

        return $this->respondAfterVerifiedCredentials(
            $request,
            $user,
            'admin',
            'admin',
            'intended:admin.dashboard',
        );
    }

    public function destroy(Request $request): RedirectResponse|JsonResponse
    {
        if ($this->isApiRequest()) {
            return $this->revokeApiToken($request);
        }

        Auth::guard('admin')->logout();
        $request->session()->forget(Auth::guard('admin')->getName());
        $request->session()->regenerateToken();

        return $this->respond('admin.login', '');
    }
}
