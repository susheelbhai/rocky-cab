<?php

namespace App\Listeners\Webpages;

use App\Events\Webpages\ContactFormSubmitted;
use App\Models\Auth\Admin;
use App\Notifications\Webpages\ContactFormSubmittedNotificationForAdmin;
use App\Notifications\Webpages\ContactFormSubmittedNotificationForUser;

class SendContactFormSubmittedNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    public function handle(ContactFormSubmitted $event): void
    {
        $admin = Admin::first();

        if ($admin) {
            $admin->notify(new ContactFormSubmittedNotificationForAdmin($event));
        }

        // Send confirmation to the user who submitted the form
        $event->data->notify(new ContactFormSubmittedNotificationForUser($event));
    }
}
