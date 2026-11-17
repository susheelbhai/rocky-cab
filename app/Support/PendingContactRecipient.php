<?php

namespace App\Support;

use Illuminate\Notifications\Notifiable;

/**
 * A lightweight, non-persisted notifiable used to deliver a contact-change OTP
 * to a NEW email or phone value (not the one currently stored on the user).
 *
 * The mail channel reads `email`, and the WhatsApp/SMS channels read `phone`
 * directly off the notifiable, so exposing them as public properties routes the
 * code to the pending value.
 */
class PendingContactRecipient
{
    use Notifiable;

    public function __construct(
        public string $name,
        public ?string $email = null,
        public ?string $phone = null,
    ) {}

    public function routeNotificationForMail(): ?string
    {
        return $this->email;
    }

    /**
     * Stable key for this recipient (used by the notification system / test
     * fakes to group sent notifications).
     */
    public function getKey(): string
    {
        return (string) ($this->email ?? $this->phone ?? '');
    }
}
