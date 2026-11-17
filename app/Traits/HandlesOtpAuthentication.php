<?php

namespace App\Traits;

use App\Http\Requests\Auth\SendOtpLoginRequest;
use App\Http\Requests\Auth\VerifyOtpLoginRequest;
use App\Services\Auth\OtpLoginService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

trait HandlesOtpAuthentication
{
    abstract protected function otpRole(): string;

    abstract protected function otpGuard(): string;

    /**
     * @return class-string<Model>
     */
    abstract protected function otpUserModel(): string;

    abstract protected function otpRedirectRoute(): string;

    abstract protected function otpSendRouteName(): string;

    abstract protected function otpVerifyRouteName(): string;

    /**
     * @return array<string, mixed>
     */
    protected function otpLoginViewData(): array
    {
        $otpService = app(OtpLoginService::class);

        return [
            'otpSendUrl' => route($this->otpSendRouteName()),
            'otpVerifyUrl' => route($this->otpVerifyRouteName()),
            'otpEnabled' => $otpService->otpLoginEnabled(),
        ];
    }

    protected function resolveOtpUser(string $identifier): ?object
    {
        $model = $this->otpUserModel();
        $identifier = trim($identifier);

        if ($identifier === '') {
            return null;
        }

        if (str_contains($identifier, '@')) {
            return $model::query()
                ->whereRaw('LOWER(TRIM(email)) = ?', [Str::lower($identifier)])
                ->first();
        }

        $normalizedPhone = $this->normalizeOtpIdentifier($identifier);
        $phoneCandidates = array_values(array_unique(array_filter([
            $identifier,
            $normalizedPhone,
            '0'.$normalizedPhone,
            '91'.$normalizedPhone,
        ])));

        return $model::query()
            ->whereIn('phone', $phoneCandidates)
            ->first();
    }

    protected function normalizeOtpIdentifier(string $identifier): string
    {
        $identifier = trim($identifier);

        if (str_contains($identifier, '@')) {
            return Str::lower($identifier);
        }

        $digits = preg_replace('/\D+/', '', $identifier) ?? '';

        if ($digits === '') {
            return $identifier;
        }

        if (str_starts_with($digits, '91') && strlen($digits) > 10) {
            $digits = substr($digits, 2);
        }

        return ltrim($digits, '0') ?: $digits;
    }

    protected function validateOtpUser(?object $user): void
    {
        //
    }

    public function sendOtp(SendOtpLoginRequest $request, OtpLoginService $otpService): RedirectResponse|JsonResponse
    {
        $identifier = $this->normalizeOtpIdentifier($request->string('identifier')->toString());
        $user = $this->resolveOtpUser($identifier);

        if ($user === null && config('otp.reveal_missing_account', false)) {
            throw ValidationException::withMessages([
                'identifier' => __('We could not find an account with that email or phone number.'),
            ]);
        }

        $sentChannels = [];

        if ($user !== null) {
            $this->validateOtpUser($user);

            try {
                $sentChannels = $otpService->send(
                    $this->otpRole(),
                    $user,
                    $identifier,
                );
            } catch (ValidationException $exception) {
                throw $exception;
            }

            if (config('otp.reveal_missing_account', false) && $sentChannels === []) {
                throw ValidationException::withMessages([
                    'identifier' => __('We could not send a login code because no delivery channel is available for this account.'),
                ]);
            }
        }

        $message = config('otp.reveal_missing_account', false)
            ? $otpService->sentSuccessMessage($sentChannels)
            : __('If an account exists, a login code has been sent.');

        if ($this->isApiRequest()) {
            return $this->respond('', $message);
        }

        $response = $this->respond('back', $message, [], 200, 'success');

        if ($response instanceof RedirectResponse) {
            return $response->with('otp_login_identifier', $request->string('identifier')->toString());
        }

        return $response;
    }

    public function verifyOtp(VerifyOtpLoginRequest $request, OtpLoginService $otpService): RedirectResponse|JsonResponse
    {
        $identifier = $this->normalizeOtpIdentifier($request->string('identifier')->toString());
        $user = $this->resolveOtpUser($identifier);

        if ($user === null || ! $otpService->verify($this->otpRole(), $identifier, $request->string('code')->toString())) {
            throw ValidationException::withMessages([
                'code' => __('The login code is invalid or has expired.'),
            ]);
        }

        $this->validateOtpUser($user);

        return $this->respondAfterVerifiedCredentials(
            $request,
            $user,
            $this->otpGuard(),
            $this->otpRole(),
            $this->otpRedirectRoute(),
        );
    }
}
