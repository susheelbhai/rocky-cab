<?php

it('ignores favicon resource failures', function () {
    expect(isIgnorableBrowserConsoleError(
        'http://localhost/favicon.ico - Failed to load resource: the server responded with a status of 404'
    ))->toBeTrue();
});

it('ignores bunny font failures when the network is down', function () {
    expect(isIgnorableBrowserConsoleError(
        'https://fonts.bunny.net/css?family=instrument-sans:400,500,600|plus-jakarta-sans:400,500,600,700 - Failed to load resource: net::ERR_INTERNET_DISCONNECTED'
    ))->toBeTrue();
});

it('ignores google font cdn failures', function () {
    expect(isIgnorableBrowserConsoleError(
        'https://fonts.googleapis.com/css2?family=Inter - Failed to load resource: net::ERR_NAME_NOT_RESOLVED'
    ))->toBeTrue();

    expect(isIgnorableBrowserConsoleError(
        'https://fonts.gstatic.com/s/inter/v18/font.woff2 - Failed to load resource: net::ERR_CONNECTION_TIMED_OUT'
    ))->toBeTrue();
});

it('does not ignore application javascript exceptions', function () {
    expect(isIgnorableBrowserConsoleError(
        'Uncaught TypeError: Cannot read properties of null (reading \'map\')'
    ))->toBeFalse();
});

it('does not ignore local asset load failures', function () {
    expect(isIgnorableBrowserConsoleError(
        'https://t41.test/build/assets/app-abc123.js - Failed to load resource: net::ERR_FAILED'
    ))->toBeFalse();
});
