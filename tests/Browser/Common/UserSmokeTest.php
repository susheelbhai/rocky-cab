<?php

use App\Models\Auth\User;
use Laravel\Dusk\Browser;

test('user notifications index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs(User::first() ?? User::factory()->create(), 'web');
        visitAndAssertNoJsErrors($browser, '/notifications');
    });
});
