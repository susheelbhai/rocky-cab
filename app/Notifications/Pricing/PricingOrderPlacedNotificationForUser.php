<?php

namespace App\Notifications\Pricing;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PricingOrderPlacedNotificationForUser extends Notification implements ShouldQueue
{
    use Queueable;

    private $data;

    /**
     * Create a new notification instance.
     */
    public function __construct($event)
    {
        $this->data = $event->data;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = [];
        if (config('mail.send_mail') == 1) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $price = '₹'.number_format((float) $this->data->price).' '.($this->data->price_suffix ?? '');

        return (new MailMessage)
            ->subject('We received your order — '.$this->data->plan_title)
            ->greeting('Hello '.$this->data->name.',')
            ->line('Thank you for your order. Here are the details:')
            ->line('Plan: '.$this->data->plan_title)
            ->line('Price: '.trim($price))
            ->line('Our team will contact you shortly to proceed.');
    }
}
