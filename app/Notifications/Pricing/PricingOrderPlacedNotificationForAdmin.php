<?php

namespace App\Notifications\Pricing;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PricingOrderPlacedNotificationForAdmin extends Notification implements ShouldQueue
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
        if (config('mail.send_mail') == 1 && isset($notifiable->email)) {
            $channels[] = 'mail';
        }
        if (config('whatsapp.send_msg') == 1 && isset($notifiable->phone)) {
            $channels[] = 'whatsapp';
        }
        $channels[] = 'database';
        $channels[] = 'broadcast';

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $price = '₹'.number_format((float) $this->data->price).' '.($this->data->price_suffix ?? '');

        return (new MailMessage)
            ->subject('New Pricing Order — '.$this->data->plan_title)
            ->greeting('Hello '.($notifiable->name ?? 'Admin').',')
            ->line('A new pricing order has been placed.')
            ->line('Plan: '.$this->data->plan_title)
            ->line('Category: '.trim(($this->data->category_title ?? '').' › '.($this->data->sub_category_title ?? ''), ' ›'))
            ->line('Price: '.trim($price))
            ->line('Customer: '.$this->data->name.' ('.$this->data->email.', '.$this->data->phone.')');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'pricing_order',
            'title' => 'New Pricing Order',
            'url' => route('admin.pricing-plan.index'),
            'data' => $this->data,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return $this->toArray($notifiable);
    }

    public function toBroadcast(object $notifiable)
    {
        return [
            'data' => $this->toArray($notifiable),
        ];
    }
}
