---
inclusion: always
---

# Notification Conventions (Event → Listener → Notification)

## When to Use

Whenever a controller action needs to notify someone (admin, user, partner, etc.), **never** send notifications directly from the controller. Always use the Event → Listener → Notification pattern.

## Pattern Overview

1. **Controller** dispatches an Event
2. **Listener** handles the Event and sends Notification(s)
3. **Notification** class defines how the message is delivered (mail, database, broadcast, whatsapp)

## Step-by-Step

### Step 1: Create the Event

Create in `app/Events/{Feature}/`. The event holds the data needed by the notification.

```php
<?php

namespace App\Events\Ecommerce;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderPlaced
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
```

### Step 2: Create the Listener

Create in `app/Listeners/{Feature}/`. Naming convention: `Send{EventName}Notification`.

The listener receives the event and sends notifications to the appropriate recipients.

```php
<?php

namespace App\Listeners\Ecommerce;

use App\Models\Auth\Admin;
use App\Events\Ecommerce\OrderPlaced;
use App\Notifications\Ecommerce\OrderPlacedNotificationForAdmin;
use App\Notifications\Ecommerce\OrderPlacedNotificationForUser;

class SendOrderPlacedNotification
{
    public function __construct()
    {
        //
    }

    public function handle(OrderPlaced $event): void
    {
        $admin = Admin::first();
        $admin->notify(new OrderPlacedNotificationForAdmin($event));
        $event->data->notify(new OrderPlacedNotificationForUser($event));
    }
}
```

### Step 3: Create the Notification Class(es)

Create in `app/Notifications/{Feature}/`. Naming convention: `{EventName}NotificationFor{Recipient}`.

Create separate notification classes for each recipient type (Admin, User, Partner, etc.).

```php
<?php

namespace App\Notifications\Ecommerce;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPlacedNotificationForAdmin extends Notification implements ShouldQueue
{
    use Queueable;

    private $data;

    public function __construct($event)
    {
        $this->data = $event->data;
    }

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
        return (new MailMessage)
            ->subject('New Order Placed')
            ->markdown('mail.order.order-placed-for-admin', [
                'data' => $this->data
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'order_placed',
            'title' => 'New Order Placed',
            'url' => route('admin.orders.show', $this->data->id),
            'data' => $this->data,
        ];
    }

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
```

### Step 4: Dispatch the Event in the Controller

```php
use App\Events\Ecommerce\OrderPlaced;

// In the controller method:
$data->save();
event(new OrderPlaced($data));

return $this->respond('admin.orders.index', 'Order placed successfully');
```

## Naming Conventions

| Artifact | Pattern | Example |
|----------|---------|---------|
| Event | `{ActionName}` | `ContactFormSubmitted`, `ProductEnquirySubmitted`, `OrderPlaced` |
| Listener | `Send{EventName}Notification` | `SendContactFormSubmittedNotification` |
| Notification | `{EventName}NotificationFor{Recipient}` | `ContactFormSubmittedNotificationForAdmin`, `ContactFormSubmittedNotificationForUser` |

## Rules Summary

1. **Never** send notifications directly from controllers — always dispatch an event
2. **Always** create an Event class in `app/Events/`
3. **Always** create a Listener in `app/Listeners/` with naming `Send{EventName}Notification`
4. **Always** create separate Notification classes per recipient in `app/Notifications/`
5. Notifications **must** implement `ShouldQueue`
6. The `via()` method must check `config('mail.send_mail')` before adding the mail channel
7. Always include `database` and `broadcast` channels
8. Use `event(new EventName($data))` to dispatch from the controller
