<?php

use App\Helpers\Helper;

test('a ten digit local number is shown with the India country code', function () {
    expect(Helper::withCountryCode('7979851485'))->toBe('+91 7979851485');
});

test('a number that already has a country code is left unchanged', function () {
    expect(Helper::withCountryCode('+91 7979851485'))->toBe('+91 7979851485')
        ->and(Helper::withCountryCode('917979851485'))->toBe('+917979851485');
});

test('a blank phone stays empty', function () {
    expect(Helper::withCountryCode(null))->toBeNull()
        ->and(Helper::withCountryCode('   '))->toBeNull();
});
