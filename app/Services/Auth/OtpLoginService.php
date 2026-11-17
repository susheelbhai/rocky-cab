<?php

namespace App\Services\Auth;

use App\Notifications\Auth\LoginOtpNotification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OtpLoginService
{
    public function otpLoginEnabled(): bool
    {
        return $this->enabledChannels() !== [];
    }

    /**
     * @return array<int, string>
     */
    public function availableChannelsForUser(object $user): array
    {
        $available = [];

        if (config('mail.send_mail') == 1 && ! empty($user->email)) {
            $available[] = 'email';
        }

        if (config('whatsapp.send_msg') == 1 && ! empty($user->phone)) {
            $available[] = 'whatsapp';
        }

        if (config('sms.enabled') == 1 && ! empty($user->phone)) {
            $available[] = 'sms';
        }

        return $available;
    }

    /**
     * @return array<int, string>
     */
    public function send(string $role, object $user, string $identifier): array
    {
        $this->ensureCanSend($role, $identifier);

        $channels = $this->availableChannelsForUser($user);

        if ($channels === []) {
            return [];
        }

        $otp = $this->generateCode();
        $cacheKey = $this->cacheKey($role, $identifier);

        Cache::put($cacheKey, [
            'hash' => Hash::make($otp),
            'attempts' => 0,
        ], now()->addMinutes((int) config('otp.expiry_minutes', 5)));

        $user->notify(new LoginOtpNotification($otp, $channels));

        RateLimiter::hit($this->sendThrottleKey($role, $identifier), config('otp.resend_cooldown_seconds', 60));

        return $channels;
    }

    /**
     * @param  array<int, string>  $channels
     */
    public function sentSuccessMessage(array $channels): string
    {
        if ($channels === []) {
            return __('A login code has been sent.');
        }

        $labels = collect($channels)
            ->map(fn (string $channel) => match ($channel) {
                'email' => __('email'),
                'sms' => __('SMS'),
                'whatsapp' => __('WhatsApp'),
                default => $channel,
            })
            ->all();

        $channelList = collect($labels)->join(', ', ' and ');

        return __('A login code has been sent on :channels.', ['channels' => $channelList]);
    }

    public function verify(string $role, string $identifier, string $code): bool
    {
        $cacheKey = $this->cacheKey($role, $identifier);
        $payload = Cache::get($cacheKey);

        if (! is_array($payload) || ! isset($payload['hash'])) {
            return false;
        }

        $maxAttempts = (int) config('otp.max_attempts', 3);
        $attempts = (int) ($payload['attempts'] ?? 0);

        if ($attempts >= $maxAttempts) {
            Cache::forget($cacheKey);

            return false;
        }

        if (! Hash::check($code, $payload['hash'])) {
            $payload['attempts'] = $attempts + 1;
            Cache::put($cacheKey, $payload, now()->addMinutes((int) config('otp.expiry_minutes', 5)));

            return false;
        }

        Cache::forget($cacheKey);
        RateLimiter::clear($this->sendThrottleKey($role, $identifier));

        return true;
    }

    public function ensureCanSend(string $role, string $identifier): void
    {
        $key = $this->sendThrottleKey($role, $identifier);

        if (! RateLimiter::tooManyAttempts($key, 1)) {
            return;
        }

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'identifier' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * @return array<int, string>
     */
    protected function enabledChannels(): array
    {
        $channels = [];

        if (config('mail.send_mail') == 1) {
            $channels[] = 'email';
        }

        if (config('whatsapp.send_msg') == 1) {
            $channels[] = 'whatsapp';
        }

        if (config('sms.enabled') == 1) {
            $channels[] = 'sms';
        }

        return $channels;
    }

    protected function generateCode(): string
    {
        $length = (int) config('otp.length', 6);
        $max = (10 ** $length) - 1;

        return str_pad((string) random_int(0, $max), $length, '0', STR_PAD_LEFT);
    }

    protected function cacheKey(string $role, string $identifier): string
    {
        return 'login_otp:'.$role.':'.hash('sha256', Str::lower(trim($identifier)));
    }

    protected function sendThrottleKey(string $role, string $identifier): string
    {
        return 'otp-send:'.$role.':'.hash('sha256', Str::lower(trim($identifier)));
    }
}
