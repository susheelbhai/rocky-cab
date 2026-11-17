<?php

use App\Support\LocalBusinessAddress;

test('an office address splits into street, city, region, and postal code', function () {
    $address = LocalBusinessAddress::fromString(
        'Office No. 403 & 407, 4th Floor, G.V. Mall, Boring Road Chauraha, Patna- 800001, Bihar',
    );

    expect($address)->toBe([
        '@type' => 'PostalAddress',
        'streetAddress' => 'Office No. 403 & 407, 4th Floor, G.V. Mall, Boring Road Chauraha',
        'postalCode' => '800001',
        'addressLocality' => 'Patna',
        'addressRegion' => 'Bihar',
    ]);
});

test('a single-line address stays the street when it has no commas', function () {
    $address = LocalBusinessAddress::fromString('12 Market Road');

    expect($address)->toBe([
        '@type' => 'PostalAddress',
        'streetAddress' => '12 Market Road',
    ]);
});

test('the office address is shown as a street line and a city line', function () {
    expect(LocalBusinessAddress::lines(
        'Office No. 403 & 407, 4th Floor, G.V. Mall, Boring Road Chauraha, Patna- 800001, Bihar',
    ))->toBe([
        'Office No. 403 & 407, 4th Floor, G.V. Mall, Boring Road Chauraha',
        'Patna, Bihar 800001',
    ]);
});

test('a blank address stays empty', function () {
    expect(LocalBusinessAddress::fromString('   '))->toBeNull()
        ->and(LocalBusinessAddress::fromString(null))->toBeNull()
        ->and(LocalBusinessAddress::lines(null))->toBe([])
        ->and(LocalBusinessAddress::lines('   '))->toBe([]);
});
