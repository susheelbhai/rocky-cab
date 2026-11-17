<?php

use App\Models\Auth\Admin;
use App\Models\Service\Service;
use Laravel\Dusk\Browser;

beforeEach(function () {
    $this->admin = Admin::first() ?? Admin::factory()->create();
});

test('admin service index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/service');
    });
});

test('admin service create has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/service/create');
    });
});

test('admin service show has no JS errors', function () {
    $service = Service::factory()->create();
    $this->browse(function (Browser $browser) use ($service) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, "/admin/service/{$service->id}");
    });
});

test('admin service edit has no JS errors', function () {
    $service = Service::factory()->create();
    $this->browse(function (Browser $browser) use ($service) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, "/admin/service/{$service->id}/edit");
    });
});
