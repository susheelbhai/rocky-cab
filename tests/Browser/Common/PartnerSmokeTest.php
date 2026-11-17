<?php

use App\Models\Auth\Partner;
use Laravel\Dusk\Browser;

test('partner notifications index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs(Partner::first() ?? Partner::factory()->create(), 'partner');
        visitAndAssertNoJsErrors($browser, '/partner/notifications');
    });
});
