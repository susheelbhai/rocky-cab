<?php

use App\Models\Service\Service;
use Laravel\Dusk\Browser;

test('services public page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/services');
    });
});

test('service detail public page has no JS errors', function () {
    $service = Service::factory()->create(['is_active' => 1]);
    $this->browse(function (Browser $browser) use ($service) {
        visitAndAssertNoJsErrors($browser, "/service/{$service->slug}");
    });
});
