<?php

use App\Services\Cab\CabWhatsAppMessage;
use Tests\TestCase;

uses(TestCase::class);

/**
 * Property 12: WhatsApp link construction.
 *
 * **Validates: Requirements 9.3, 9.4**
 */
function randomWhatsAppText(int $length): string
{
    $alphabet = ['a', 'B', 'z', 'Q', '0', '7', ' ', ' ', '-', '→', '&', '=', '?', '#', '%', '+', '/', 'é', '₹', "'", '"'];
    $out = '';
    for ($i = 0; $i < $length; $i++) {
        $out .= $alphabet[mt_rand(0, count($alphabet) - 1)];
    }

    return $out;
}

test('message starts with greeting and contains subject; wa.me url round trips', function () {
    mt_srand(20260112);
    $service = new CabWhatsAppMessage;

    for ($i = 0; $i < 300; $i++) {
        $greeting = 'Hello '.trim(randomWhatsAppText(mt_rand(1, 20))).'x';
        config(['app.whatsapp_greeting' => $greeting]);

        $subject = mt_rand(0, 3) === 0 ? null : 'Z'.trim(randomWhatsAppText(mt_rand(1, 25))).'Z';
        $message = $service->make($subject);

        expect(str_starts_with($message, trim($greeting)))->toBeTrue();
        if ($subject !== null) {
            expect(str_contains($message, trim($subject)))->toBeTrue();
        }

        $phone = '+'.mt_rand(1, 99).' ('.mt_rand(100, 999).') '.mt_rand(1000000, 9999999);
        $digits = preg_replace('/\D+/', '', $phone);
        $url = 'https://wa.me/'.$digits.'?text='.rawurlencode($message);

        expect($url)->toStartWith('https://wa.me/'.$digits.'?text=');
        expect($digits)->toMatch('/^\d+$/');

        $query = parse_url($url, PHP_URL_QUERY);
        parse_str($query, $parsed);
        expect($parsed['text'])->toBe($message);
        expect(rawurldecode(substr($query, strlen('text='))))->toBe($message);
    }
});
