<?php

namespace App\Listeners\Auth;

use App\Events\Auth\PartnerCreated;
use App\Notifications\Auth\PartnerCreatedNotificationForPartner;

class SendPartnerCreatedNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(PartnerCreated $user): void
    {
        $user->data->notify(new PartnerCreatedNotificationForPartner($user));
    }
}
