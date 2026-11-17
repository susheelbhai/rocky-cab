<?php

use Illuminate\Support\Facades\Route;
use Laravel\Dusk\Browser;

beforeEach(function () {
    if (! Route::has('login')) {
        $this->markTestSkipped('User auth routes not registered.');
    }
});

test('user login page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/login');
    });
});

test('user register page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/register');
    });
});

test('user forgot password page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/forgot-password');
    });
});
