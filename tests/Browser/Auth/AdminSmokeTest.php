<?php

use Laravel\Dusk\Browser;

test('admin login page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/admin/login');
    });
});

test('admin forgot password page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/admin/forgot-password');
    });
});
