<?php

use App\Models\Auth\Admin;
use Laravel\Dusk\Browser;

beforeEach(function () {
    $this->admin = Admin::first() ?? Admin::factory()->create();
});

test('admin dashboard has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin');
    });
});

test('admin profile page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/settings/profile');
    });
});

test('admin password page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/settings/password');
    });
});

test('admin appearance page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/settings/appearance');
    });
});
