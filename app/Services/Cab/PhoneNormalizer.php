<?php

namespace App\Services\Cab;

final class PhoneNormalizer
{
    /**
     * Returns a 10-digit Indian mobile number (starting 6-9), or null when invalid.
     */
    public static function normalize(string $input): ?string
    {
        $cleaned = str_replace([' ', '-'], '', $input);

        if (preg_match('/^(?:\+91)?([6-9][0-9]{9})\z/', $cleaned, $matches) !== 1) {
            return null;
        }

        return $matches[1];
    }
}
