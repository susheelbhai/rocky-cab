<?php

namespace App\Listeners\Cab;

use App\Events\Cab\BookingEnquirySubmitted;
use App\Notifications\Cab\BookingEnquirySubmittedNotificationForAdmin;

class SendBookingEnquirySubmittedNotification
{
    public function handle(BookingEnquirySubmitted $event): void
    {
        $admin = \App\Models\Auth\Admin::first();

        if ($admin) {
            $admin->notify(new BookingEnquirySubmittedNotificationForAdmin($event));
        }
    }
}
