<?php

use App\Services\Cab\RupeeFormatter;

/**
 * Property 9: Rupee formatting round trip.
 *
 * **Validates: Requirements 7.3**
 */
test('rupee formatting round trips with Indian grouping for any non-negative integer', function () {
    mt_srand(20260101);

    $amounts = [0, 9, 99, 100, 999, 1000, 9999, 10000, 99999, 100000, 1234567, 12345678, 999999999, PHP_INT_MAX];

    // Spread across digit lengths so every grouping depth is exercised.
    for ($i = 0; $i < 300; $i++) {
        $digits = mt_rand(1, 12);
        $max = (int) min(10 ** $digits - 1, PHP_INT_MAX);
        $amounts[] = mt_rand(0, $max);
    }

    foreach ($amounts as $amount) {
        $formatted = RupeeFormatter::format($amount);

        expect(str_starts_with($formatted, '₹'))->toBeTrue("missing symbol for {$amount}");

        $stripped = str_replace(['₹', ','], '', $formatted);
        expect($stripped)->toBe((string) $amount);

        $groups = explode(',', substr($formatted, strlen('₹')));
        $last = array_pop($groups);
        expect(strlen($last))->toBe(min(3, strlen((string) $amount)));

        foreach ($groups as $index => $group) {
            if ($index === 0) {
                expect(strlen($group))->toBeBetween(1, 2);
            } else {
                expect(strlen($group))->toBe(2);
            }
        }
    }
});
