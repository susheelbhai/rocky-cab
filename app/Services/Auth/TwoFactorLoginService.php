<?php

namespace App\Services\Auth;

use App\Support\TwoFactorAuth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Events\TwoFactorAuthenticationFailed;
use Laravel\Fortify\Events\ValidTwoFactorAuthenticationCodeProvided;
use Laravel\Fortify\Fortify;

class TwoFactorLoginService
{
    public function __construct(private TwoFactorAuthenticationProvider $provider) {}

    public function challengeResponse(
        Request $request,
        object $user,
        string $role,
        string $guard,
        string $redirectRoute,
    ): RedirectResponse|JsonResponse {
        if ($this->isApiRequest()) {
            $token = Str::random(64);

            Cache::put($this->cacheKey($token), [
                'user_id' => $user->getKey(),
                'user_class' => $user::class,
                'role' => $role,
                'guard' => $guard,
                'remember' => $request->boolean('remember'),
                'redirect' => $redirectRoute,
            ], now()->addMinutes(10));

            return $this->jsonResponse('Two-factor authentication required.', [
                'two_factor' => true,
                'two_factor_token' => $token,
            ]);
        }

        $request->session()->put([
            'login.id' => $user->getKey(),
            'login.remember' => $request->boolean('remember'),
            'login.guard' => $guard,
            'login.role' => $role,
            'login.redirect' => $redirectRoute,
            'login.user_class' => $user::class,
        ]);

        return redirect()->route(TwoFactorAuth::challengeRouteName($role));
    }

    /**
     * @return array{user: object, role: string, guard: string, remember: bool, redirect: string, token?: string}
     */
    public function challengedContext(Request $request, string $role): array
    {
        if ($this->isApiRequest() || $request->filled('two_factor_token')) {
            $token = (string) $request->input('two_factor_token');
            $payload = Cache::get($this->cacheKey($token));

            if (! is_array($payload) || ($payload['role'] ?? null) !== $role) {
                throw ValidationException::withMessages([
                    'code' => [__('The two-factor challenge has expired. Please log in again.')],
                ]);
            }

            $user = $this->resolveUser($payload);

            return [
                'user' => $user,
                'role' => $role,
                'guard' => (string) $payload['guard'],
                'remember' => (bool) $payload['remember'],
                'redirect' => (string) $payload['redirect'],
                'token' => $token,
            ];
        }

        $sessionRole = $request->session()->get('login.role');
        $userClass = $request->session()->get('login.user_class');
        $userId = $request->session()->get('login.id');

        if ($sessionRole !== $role || ! is_string($userClass) || $userId === null) {
            throw ValidationException::withMessages([
                'code' => [__('The two-factor challenge has expired. Please log in again.')],
            ]);
        }

        $user = $userClass::query()->find($userId);

        if ($user === null) {
            throw ValidationException::withMessages([
                'code' => [__('The two-factor challenge has expired. Please log in again.')],
            ]);
        }

        return [
            'user' => $user,
            'role' => $role,
            'guard' => (string) $request->session()->get('login.guard', $role === 'user' ? 'web' : $role),
            'remember' => (bool) $request->session()->get('login.remember', false),
            'redirect' => (string) $request->session()->get('login.redirect', TwoFactorAuth::loginRouteName($role)),
        ];
    }

    public function hasChallengedUser(Request $request, string $role): bool
    {
        try {
            $this->challengedContext($request, $role);

            return true;
        } catch (ValidationException) {
            return false;
        }
    }

    public function complete(Request $request, string $role): RedirectResponse|JsonResponse
    {
        $context = $this->challengedContext($request, $role);
        $user = $context['user'];

        if ($recoveryCode = $this->validRecoveryCode($request, $user)) {
            $user->replaceRecoveryCode($recoveryCode);
        } elseif (! $this->hasValidCode($request, $user)) {
            event(new TwoFactorAuthenticationFailed($user));

            throw ValidationException::withMessages([
                'code' => [__('The provided two factor authentication code was invalid.')],
            ]);
        }

        event(new ValidTwoFactorAuthenticationCodeProvided($user));

        if (isset($context['token'])) {
            Cache::forget($this->cacheKey($context['token']));
        } elseif ($request->hasSession()) {
            $request->session()->forget([
                'login.id',
                'login.remember',
                'login.guard',
                'login.role',
                'login.redirect',
                'login.user_class',
            ]);
        }

        if ($this->isApiRequest()) {
            $token = $user->createToken("{$role}-token", ["role:{$role}"])->plainTextToken;

            return $this->jsonResponse('Login successful', [
                'token' => $token,
                'user' => $user,
            ]);
        }

        Auth::guard($context['guard'])->login($user, $context['remember']);
        $request->session()->regenerate();

        $redirect = $context['redirect'];

        if (str_starts_with($redirect, 'intended:')) {
            $routeName = substr($redirect, strlen('intended:'));

            return \App\Support\IntendedRedirect::to($routeName);
        }

        return redirect()->route($redirect);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function jsonResponse(string $message, array $data, int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => $status < 400,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    private function isApiRequest(): bool
    {
        return request()->attributes->get('render_type') === 'json';
    }

    private function hasValidCode(Request $request, object $user): bool
    {
        $code = $request->input('code');

        if (! is_string($code) || $code === '' || empty($user->two_factor_secret)) {
            return false;
        }

        return $this->provider->verify(
            Fortify::currentEncrypter()->decrypt($user->two_factor_secret),
            $code,
        );
    }

    private function validRecoveryCode(Request $request, object $user): ?string
    {
        $code = $request->input('recovery_code');

        if (! is_string($code) || $code === '' || empty($user->two_factor_recovery_codes)) {
            return null;
        }

        return collect($user->recoveryCodes())->first(function (string $recoveryCode) use ($code) {
            return hash_equals($recoveryCode, $code);
        });
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function resolveUser(array $payload): object
    {
        $userClass = $payload['user_class'] ?? null;

        if (! is_string($userClass) || ! class_exists($userClass)) {
            throw ValidationException::withMessages([
                'code' => [__('The two-factor challenge has expired. Please log in again.')],
            ]);
        }

        $user = $userClass::query()->find($payload['user_id'] ?? null);

        if ($user === null) {
            throw ValidationException::withMessages([
                'code' => [__('The two-factor challenge has expired. Please log in again.')],
            ]);
        }

        return $user;
    }

    private function cacheKey(string $token): string
    {
        return 'two_factor_login:'.$token;
    }
}
