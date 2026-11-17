<?php

namespace App\Listeners\Auth;

use SocialiteProviders\Apple\Provider;
use SocialiteProviders\Manager\SocialiteWasCalled;

class SocialiteProvidersListener
{
    /**
     * Handle the event.
     */
    public function handle(SocialiteWasCalled $event): void
    {
        $event->extendSocialite('apple', Provider::class);
        $event->extendSocialite('amazon', \SocialiteProviders\Amazon\Provider::class);
    }
}
