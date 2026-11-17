<?php

use Laravel\Dusk\Browser;

test('home page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/');
    });
});

test('about page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/about');
    });
});

test('contact page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/contact');
    });
});

test('faq page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/faq');
    });
});

test('privacy page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/privacy');
    });
});

test('tnc page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/tnc');
    });
});

test('refund page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/refund');
    });
});
