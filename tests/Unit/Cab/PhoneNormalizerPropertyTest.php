<?php

use App\Services\Cab\PhoneNormalizer;

/**
 * Feature: rocky-cab-website, Property 1: Phone validation and normalisation
 *
 * Validates: Requirements 1.4, 3.5
 */
function phoneRandomDigits(int $length, string $first = '0123456789'): string
{
    $digits = $first[mt_rand(0, strlen($first) - 1)];
    for ($i = 1; $i < $length; $i++) {
        $digits .= (string) mt_rand(0, 9);
    }

    return $digits;
}

function phoneWithSeparators(string $value): string
{
    $out = '';
    foreach (str_split($value) as $char) {
        $out .= $char;
        $out .= ['', '', ' ', '-'][mt_rand(0, 3)];
    }

    return $out;
}

test('valid numbers normalise to the bare 10-digit form and are idempotent', function () {
    mt_srand(20260101);

    for ($i = 0; $i < 200; $i++) {
        $number = phoneRandomDigits(10, '6789');
        $input = (mt_rand(0, 1) === 1 ? '+91' : '').$number;
        $input = phoneWithSeparators($input);

        $result = PhoneNormalizer::normalize($input);

        expect($result)->toBe($number, "input: {$input}");
        expect($result)->toMatch('/^[6-9][0-9]{9}$/');
        expect(PhoneNormalizer::normalize($result))->toBe($result);
    }
});

test('invalid numbers return null', function () {
    mt_srand(20260102);

    for ($i = 0; $i < 200; $i++) {
        $input = match ($i % 6) {
            0 => phoneRandomDigits(10, '012345'),
            1 => phoneRandomDigits(mt_rand(1, 9), '6789'),
            2 => phoneRandomDigits(mt_rand(11, 14), '6789'),
            3 => '+91'.phoneRandomDigits(mt_rand(1, 9), '6789'),
            4 => '+'.mt_rand(1, 90).phoneRandomDigits(10, '6789'),
            default => phoneRandomDigits(10, '6789').chr(mt_rand(97, 122)),
        };

        expect(PhoneNormalizer::normalize($input))->toBeNull("input: {$input}");
    }

    expect(PhoneNormalizer::normalize(''))->toBeNull();
});

test('result agrees with the reference predicate for arbitrary strings', function () {
    mt_srand(20260103);
    $alphabet = '0123456789 -+91abc';

    for ($i = 0; $i < 500; $i++) {
        $length = mt_rand(0, 16);
        $input = '';
        for ($j = 0; $j < $length; $j++) {
            $input .= $alphabet[mt_rand(0, strlen($alphabet) - 1)];
        }

        $stripped = str_replace([' ', '-'], '', $input);
        $valid = preg_match('/^(\+91)?[6-9][0-9]{9}$/D', $stripped) === 1;
        $expected = $valid ? substr($stripped, -10) : null;

        expect(PhoneNormalizer::normalize($input))->toBe($expected, "input: {$input}");
    }
});
