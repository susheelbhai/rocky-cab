<?php

use Laravel\Dusk\Browser;

test('partner login page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/partner/login');
    });
});

test('partner forgot password page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/partner/forgot-password');
    });
});
