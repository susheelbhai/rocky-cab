<?php

namespace App\Notifications\Auth;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginOtpNotification extends Notification
{
    /**
     * @param  array<int, string>  $channels
     */
    public function __construct(
        private readonly string $otp,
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
            ->subject(__('Your login code'))
            ->markdown('mail.auth.login-otp', [
                'recipientName' => $notifiable->name ?? 'User',
                'otp' => $this->otp,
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
            'message' => __('Your :app login code is :code. It expires in :minutes minutes.', [
                'app' => config('app.name'),
                'code' => $this->otp,
                'minutes' => $expiry,
            ]),
        ];
    }

    /**
     * @return array{otp: string}
     */
    public function toSmsOtp(object $notifiable): array
    {
        return [
            'otp' => $this->otp,
        ];
    }
}
