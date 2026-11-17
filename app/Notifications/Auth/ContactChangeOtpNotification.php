<?php

namespace App\Notifications\Auth;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Sends a one-time verification code to a NEW email or phone value that a user
 * is trying to set on their profile. The code must be confirmed before the new
 * contact value overwrites the working credential, preventing lockouts from a
 * mistyped email/phone.
 */
class ContactChangeOtpNotification extends Notification
{
    /**
     * @param  'email'|'phone'  $field
     * @param  array<int, string>  $channels
     */
    public function __construct(
        private readonly string $otp,
        private readonly string $field,
        private readonly array $channels,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $notificationChannels = [];

        foreach ($this->channels as $channel) {
            $notificationChannels[] = match ($channel) {
                'whatsapp' => 'whatsapp',
                'sms' => 'sms',
                default => 'mail',
            };
        }

        return array_values(array_unique($notificationChannels));
    }

    public function toMail(object $notifiable): MailMessage
    {
        $expiryMinutes = (int) config('otp.expiry_minutes', 5);

        return (new MailMessage)
            ->subject(__('Confirm your new :field', ['field' => $this->fieldLabel()]))
            ->markdown('mail.auth.contact-change-otp', [
                'recipientName' => $notifiable->name ?? 'User',
                'otp' => $this->otp,
                'field' => $this->fieldLabel(),
                'expiryMinutes' => $expiryMinutes,
            ]);
    }

    /**
     * @return array{message: string}
     */
    public function toWhatsAppText(object $notifiable): array
    {
        $expiry = (int) config('otp.expiry_minutes', 5);

        return [
            'message' => __('Your :app code to confirm your new :field is :code. It expires in :minutes minutes.', [
                'app' => config('app.name'),
                'field' => $this->fieldLabel(),
                'code' => $this->otp,
                'minutes' => $expiry,
            ]),
        ];
    }

    /**
     * Sent as a full text message (not the generic login-OTP template) so the
     * SMS clearly states it is a contact-change confirmation.
     *
     * @return array{message: string}
     */
    public function toSms(object $notifiable): array
    {
        $expiry = (int) config('otp.expiry_minutes', 5);

        return [
            'message' => __('Your :app code to confirm your new :field is :code. It expires in :minutes minutes. Do not share this code.', [
                'app' => config('app.name'),
                'field' => $this->fieldLabel(),
                'code' => $this->otp,
                'minutes' => $expiry,
            ]),
        ];
    }

    private function fieldLabel(): string
    {
        return $this->field === 'email' ? __('email address') : __('phone number');
    }
}
