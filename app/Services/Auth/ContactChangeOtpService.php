<?php

namespace App\Services\Auth;

use App\Notifications\Auth\ContactChangeOtpNotification;
use App\Support\PendingContactRecipient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/**
 * Issues and verifies one-time codes used to confirm a NEW email or phone
 * value before it is written to a user's account. The code is delivered to the
 * new value itself (proving ownership), so a mistyped or malicious value can
 * never overwrite the working credential.
 *
 * Cache namespace is separate from the login OTP (OtpLoginService) to avoid
 * collisions.
 */
class ContactChangeOtpService
{
    /**
     * Send an OTP to the new contact value and stash the pending change.
     *
     * @param  'email'|'phone'  $field
     * @return array<int, string> channels the code was sent through
     *                            Returns the channels used, or an empty array when no delivery channel is
     *                            available for this field type (caller should then apply the change
     *                            directly, since verification is impossible in the current config).
     *
     * @throws ValidationException when throttled
     */
    public function send(string $role, object $user, string $field, string $newValue): array
    {
        $channels = $this->channelsForField($field, $newValue);

        if ($channels === []) {
            return [];
        }

        $identifier = $this->identifier($role, (int) $user->id, $field);

        $this->ensureCanSend($identifier);

        $otp = $this->generateCode();

        Cache::put($this->cacheKey($identifier), [
            'hash' => Hash::make($otp),
            'attempts' => 0,
            'field' => $field,
            'value' => $newValue,
        ], now()->addMinutes((int) config('otp.expiry_minutes', 5)));

        $recipient = new PendingContactRecipient(
            name: (string) ($user->name ?? 'User'),
            email: $field === 'email' ? $newValue : null,
            phone: $field === 'phone' ? $newValue : null,
        );

        $recipient->notify(new ContactChangeOtpNotification($otp, $field, $channels));

        RateLimiter::hit($this->throttleKey($identifier), (int) config('otp.resend_cooldown_seconds', 60));

        return $channels;
    }

    /**
     * Verify a code for a pending change and return the new value on success.
     *
     * @param  'email'|'phone'  $field
     * @return string|null the confirmed new value, or null if verification failed
     */
    public function verify(string $role, int $userId, string $field, string $code): ?string
    {
        $identifier = $this->identifier($role, $userId, $field);
        $cacheKey = $this->cacheKey($identifier);
        $payload = Cache::get($cacheKey);

        if (! is_array($payload) || ! isset($payload['hash'], $payload['value']) || ($payload['field'] ?? null) !== $field) {
            return null;
        }

        $maxAttempts = (int) config('otp.max_attempts', 3);
        $attempts = (int) ($payload['attempts'] ?? 0);

        if ($attempts >= $maxAttempts) {
            Cache::forget($cacheKey);

            return null;
        }

        if (! Hash::check($code, $payload['hash'])) {
            $payload['attempts'] = $attempts + 1;
            Cache::put($cacheKey, $payload, now()->addMinutes((int) config('otp.expiry_minutes', 5)));

            return null;
        }

        Cache::forget($cacheKey);
        RateLimiter::clear($this->throttleKey($identifier));

        return (string) $payload['value'];
    }

    /**
     * Re-send the OTP for an already-pending change, reusing the stored new
     * value. A fresh code is generated (attempts reset) and delivered again.
     *
     * @param  'email'|'phone'  $field
     * @return array<int, string> channels the code was sent through, or an empty
     *                            array when there is no pending change for this field
     *
     * @throws ValidationException when throttled
     */
    public function resend(string $role, object $user, string $field): array
    {
        $identifier = $this->identifier($role, (int) $user->id, $field);
        $payload = Cache::get($this->cacheKey($identifier));

        if (! is_array($payload) || ! isset($payload['value']) || ($payload['field'] ?? null) !== $field) {
            return [];
        }

        return $this->send($role, $user, $field, (string) $payload['value']);
    }

    /**
     * Return the pending new values keyed by field (email/phone), if any.
     *
     * @return array<string, string>
     */
    public function pending(string $role, int $userId): array
    {
        $pending = [];

        foreach (['email', 'phone'] as $field) {
            $payload = Cache::get($this->cacheKey($this->identifier($role, $userId, $field)));

            if (is_array($payload) && isset($payload['value'])) {
                $pending[$field] = (string) $payload['value'];
            }
        }

        return $pending;
    }

    /**
     * Whether a pending change exists for a single field.
     *
     * @param  'email'|'phone'  $field
     */
    public function isPending(string $role, int $userId, string $field): bool
    {
        $payload = Cache::get($this->cacheKey($this->identifier($role, $userId, $field)));

        return is_array($payload) && isset($payload['value']) && ($payload['field'] ?? null) === $field;
    }

    /**
     * Discard any pending change for the given field.
     *
     * @param  'email'|'phone'  $field
     */
    public function forget(string $role, int $userId, string $field): void
    {
        Cache::forget($this->cacheKey($this->identifier($role, $userId, $field)));
    }

    public function ensureCanSend(string $identifier): void
    {
        $key = $this->throttleKey($identifier);

        if (! RateLimiter::tooManyAttempts($key, 1)) {
            return;
        }

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'code' => [trans_choice(
                'Please wait :seconds second before requesting another code.|Please wait :seconds seconds before requesting another code.',
                $seconds,
                ['seconds' => $seconds],
            )],
        ]);
    }

    /**
     * @param  'email'|'phone'  $field
     * @return array<int, string>
     */
    protected function channelsForField(string $field, string $newValue): array
    {
        if ($field === 'email') {
            return config('mail.send_mail') == 1 && $newValue !== '' ? ['email'] : [];
        }

        $channels = [];

        if (config('whatsapp.send_msg') == 1 && $newValue !== '') {
            $channels[] = 'whatsapp';
        }

        if (config('sms.enabled') == 1 && $newValue !== '') {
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

    protected function identifier(string $role, int $userId, string $field): string
    {
        return "{$role}:{$userId}:{$field}";
    }

    protected function cacheKey(string $identifier): string
    {
        return 'contact_change:'.hash('sha256', $identifier);
    }

    protected function throttleKey(string $identifier): string
    {
        return 'contact_change_send:'.hash('sha256', $identifier);
    }
}
