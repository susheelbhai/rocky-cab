<?php

namespace App\Listeners\Pricing;

use App\Events\Pricing\PricingOrderPlaced;
use App\Models\Auth\Admin;
use App\Notifications\Pricing\PricingOrderPlacedNotificationForAdmin;
use App\Notifications\Pricing\PricingOrderPlacedNotificationForUser;

class SendPricingOrderPlacedNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    public function handle(PricingOrderPlaced $event): void
    {
        $admin = Admin::first();

        if ($admin) {
            $admin->notify(new PricingOrderPlacedNotificationForAdmin($event));
        }

        // Confirmation to the customer who placed the order
        $event->data->notify(new PricingOrderPlacedNotificationForUser($event));
    }
}
