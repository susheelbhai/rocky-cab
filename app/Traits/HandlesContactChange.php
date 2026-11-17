<?php

namespace App\Traits;

use App\Services\Auth\ContactChangeOtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

/**
 * Shared logic for OTP-gated email/phone changes on profile screens.
 *
 * When a profile update changes the email or phone, the new value is NOT written
 * immediately. Instead an OTP is sent to the new value and the change is held
 * until the user confirms it, so a mistyped or malicious value can never
 * overwrite the working credential and lock the user out.
 *
 * The host controller must extend the base Controller (for `respond()`).
 */
trait HandlesContactChange
{
    /**
     * Compare the submitted email/phone against the stored values. Unchanged
     * values are written directly onto the model; changed values are deferred
     * and an OTP is dispatched to each new value.
     *
     * The caller is responsible for saving the model (name, media, etc.). This
     * method only sets/holds the contact fields.
     *
     * @param  array<string, mixed>  $validated
     * @return array<int, string> the fields ('email'/'phone') that are now pending confirmation
     */
    protected function applyContactChange(object $user, string $role, array $validated): array
    {
        $service = app(ContactChangeOtpService::class);
        $pending = [];

        foreach (['email', 'phone'] as $field) {
            if (! array_key_exists($field, $validated)) {
                continue;
            }

            $newValue = $validated[$field];
            $newValue = $newValue === null ? null : (string) $newValue;

            if ($field === 'email' && $newValue !== null) {
                $newValue = mb_strtolower(trim($newValue));
            }

            $currentValue = $user->{$field} !== null ? (string) $user->{$field} : null;

            // No change (loose compare handles null vs empty string).
            if ($this->contactValuesMatch($currentValue, $newValue)) {
                continue;
            }

            // Clearing an optional value (e.g. removing phone) needs no verification.
            if ($newValue === null || $newValue === '') {
                $user->{$field} = null;
                $service->forget($role, (int) $user->id, $field);

                continue;
            }

            // Defer the write: send an OTP to the new value and hold the change.
            try {
                $channels = $service->send($role, $user, $field, $newValue);
            } catch (ValidationException $e) {
                // A per-field cooldown from a very recent send is still active.
                // The change is already pending in the cache, so we cannot send
                // a fresh code yet — but we must NOT fail the whole profile
                // update. Treat the field as still pending; the user confirms
                // with the code already sent or uses "Resend" once it clears.
                if ($service->isPending($role, (int) $user->id, $field)) {
                    $pending[] = $field;

                    continue;
                }

                throw $e;
            }

            if ($channels === []) {
                // No delivery channel is configured for this field type, so
                // verification is impossible. Apply the change directly rather
                // than permanently blocking the user from updating it.
                $user->{$field} = $newValue;

                if ($field === 'email' && $user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail) {
                    $user->email_verified_at = null;
                }

                continue;
            }

            $pending[] = $field;
        }

        return $pending;
    }

    /**
     * Build the flash/JSON message describing which contact changes are pending.
     *
     * @param  array<int, string>  $pending
     */
    protected function contactChangePendingMessage(array $pending, string $baseMessage): string
    {
        if ($pending === []) {
            return $baseMessage;
        }

        $labels = array_map(
            fn (string $field) => $field === 'email' ? __('email address') : __('phone number'),
            $pending,
        );

        $list = collect($labels)->join(', ', ' '.__('and').' ');

        return __('Your profile was updated. We sent a code to your new :list — enter it to confirm the change.', [
            'list' => $list,
        ]);
    }

    /**
     * Verify a contact-change OTP and persist the confirmed value.
     *
     * @throws ValidationException on invalid/expired code
     */
    protected function confirmContactChange(object $user, string $role, string $field, string $code, string $editRoute): RedirectResponse|JsonResponse
    {
        if (! in_array($field, ['email', 'phone'], true)) {
            throw ValidationException::withMessages([
                'field' => [__('Invalid field.')],
            ]);
        }

        $service = app(ContactChangeOtpService::class);
        $newValue = $service->verify($role, (int) $user->id, $field, $code);

        if ($newValue === null) {
            throw ValidationException::withMessages([
                'code' => [__('The code is invalid or has expired.')],
            ]);
        }

        $user->{$field} = $newValue;

        // The OTP was delivered to the new address, so ownership is already
        // proven. Keep the account verified instead of sending a second
        // Laravel verification email.
        if ($field === 'email') {
            $user->email_verified_at = now();
        }

        $user->save();

        $label = $field === 'email' ? __('email address') : __('phone number');

        return $this->respond($editRoute, __('Your :field has been updated.', ['field' => $label]));
    }

    /**
     * Discard a pending email/phone change so the user can enter a different
     * value (e.g. they mistyped the address). Nothing is written to the model.
     */
    protected function cancelContactChange(object $user, string $role, string $field, string $editRoute): RedirectResponse|JsonResponse
    {
        if (! in_array($field, ['email', 'phone'], true)) {
            throw ValidationException::withMessages([
                'field' => [__('Invalid field.')],
            ]);
        }

        app(ContactChangeOtpService::class)->forget($role, (int) $user->id, $field);

        $label = $field === 'email' ? __('email address') : __('phone number');

        return $this->respond($editRoute, __('The pending :field change was cancelled.', ['field' => $label]));
    }

    /**
     * Re-send the OTP for a pending email/phone change to the same new value.
     *
     * The per-value cooldown still applies: if the previous code was sent too
     * recently, a throttle message is surfaced on the `resend` key so the UI can
     * show a clear "please wait N seconds" notice next to the Resend button.
     *
     * @throws ValidationException on throttle or when nothing is pending
     */
    protected function resendContactChange(object $user, string $role, string $field, string $editRoute): RedirectResponse|JsonResponse
    {
        if (! in_array($field, ['email', 'phone'], true)) {
            throw ValidationException::withMessages([
                'resend' => [__('Invalid field.')],
            ]);
        }

        try {
            $channels = app(ContactChangeOtpService::class)->resend($role, $user, $field);
        } catch (ValidationException $e) {
            // ensureCanSend() throws the cooldown message on the `code` key.
            // Re-key it to `resend` so it appears beside the Resend button
            // instead of on the confirmation code input.
            $message = collect($e->errors())->flatten()->first()
                ?? __('Please wait before requesting another code.');

            throw ValidationException::withMessages([
                'resend' => [$message],
            ]);
        }

        if ($channels === []) {
            throw ValidationException::withMessages([
                'resend' => [__('There is no pending change to resend.')],
            ]);
        }

        $label = $field === 'email' ? __('email address') : __('phone number');

        return $this->respond($editRoute, __('We sent a new code to your new :field.', ['field' => $label]));
    }

    private function contactValuesMatch(?string $a, ?string $b): bool
    {
        $a = $a === null ? '' : trim($a);
        $b = $b === null ? '' : trim($b);

        return $a === $b;
    }
}
