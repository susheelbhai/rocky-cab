<?php

namespace App\Services\Cab;

final class RupeeFormatter
{
    /**
     * Indian digit grouping, e.g. 125000 => "₹1,25,000".
     */
    public static function format(int $amount): string
    {
        $sign = $amount < 0 ? '-' : '';
        $digits = ltrim((string) $amount, '-');

        if (strlen($digits) > 3) {
            $head = preg_replace('/\B(?=([0-9]{2})+(?![0-9]))/', ',', substr($digits, 0, -3));
            $digits = $head.','.substr($digits, -3);
        }

        return $sign.'₹'.$digits;
    }
}
