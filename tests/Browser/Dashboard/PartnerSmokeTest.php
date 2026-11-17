<?php

use App\Models\Auth\Partner;
use Laravel\Dusk\Browser;

beforeEach(function () {
    $this->partner = Partner::first() ?? Partner::factory()->create();
});

test('partner dashboard has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->partner, 'partner');
        visitAndAssertNoJsErrors($browser, '/partner');
    });
});

test('partner profile page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->partner, 'partner');
        visitAndAssertNoJsErrors($browser, '/partner/settings/profile');
    });
});

test('partner appearance page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->partner, 'partner');
        visitAndAssertNoJsErrors($browser, '/partner/settings/appearance');
    });
});
