<?php

use App\Models\Auth\User;
use Illuminate\Support\Facades\Route;
use Laravel\Dusk\Browser;

beforeEach(function () {
    $this->user = User::first() ?? User::factory()->create();
});

test('user dashboard has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->user, 'web');
        visitAndAssertNoJsErrors($browser, '/dashboard');
    });
});

test('user profile page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->user, 'web');
        visitAndAssertNoJsErrors($browser, '/profile');
    });
});

test('user appearance page has no JS errors', function () {
    if (! Route::has('appearance.edit')) {
        $this->markTestSkipped('User appearance route not available.');
    }

    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->user, 'web');
        visitAndAssertNoJsErrors($browser, '/settings/appearance');
    });
});
