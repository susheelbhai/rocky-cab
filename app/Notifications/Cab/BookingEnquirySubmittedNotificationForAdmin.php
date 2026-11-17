<?php

namespace App\Notifications\Cab;

use App\Traits\BuildsNotificationLink;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingEnquirySubmittedNotificationForAdmin extends Notification implements ShouldQueue
{
    use BuildsNotificationLink, Queueable;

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
     */
    public function via(object $notifiable): array
    {
        $channels = [];
        if (config('mail.send_mail') == 1 && isset($notifiable->email)) {
            $channels[] = 'mail';
        }
        $channels[] = 'database';
        $channels[] = 'broadcast';

        return $channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Cab Booking Enquiry')
            ->greeting('Hello '.($notifiable->name ?? 'Admin').',')
            ->line('A new booking enquiry was received.')
            ->line('Name: '.$this->data->name)
            ->line('Phone: '.$this->data->phone)
            ->line('Travel date: '.$this->data->travel_date?->format('jS F Y').' '.$this->data->travel_time);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'booking_enquiry',
            'title' => 'New Cab Booking Enquiry',
            ...$this->notificationLink('admin.cab.enquiries.show', [
                'id' => $this->data->id,
            ]),
            'data' => $this->data,
        ];
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase(object $notifiable): array
    {
        return $this->toArray($notifiable);
    }

    /**
     * Get the broadcast (push) representation of the notification.
     */
    public function toBroadcast(object $notifiable)
    {
        return [
            'data' => $this->toArray($notifiable),
        ];
    }
}
