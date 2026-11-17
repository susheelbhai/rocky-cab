<?php

namespace App\Services\Cab;

final class CabWhatsAppMessage
{
    /**
     * Greeting from config, followed by the route or vehicle name when given.
     */
    public function make(?string $subject): string
    {
        $greeting = trim((string) config('app.whatsapp_greeting', ''));
        $subject = trim((string) $subject);

        return trim($greeting.($subject !== '' ? ' '.$subject : ''));
    }
}
