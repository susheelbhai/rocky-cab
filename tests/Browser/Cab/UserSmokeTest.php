<?php

use App\Models\Cab\CabRoute;
use App\Models\Cab\Vehicle;
use Laravel\Dusk\Browser;

test('cab home has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/');
    });
});

test('cab routes index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/routes');
    });
});

test('cab route detail has no JS errors', function () {
    $route = CabRoute::whereIsActive(1)->first() ?? CabRoute::factory()->create(['is_active' => 1]);

    $this->browse(function (Browser $browser) use ($route) {
        visitAndAssertNoJsErrors($browser, "/routes/{$route->slug}");
    });
});

test('cab fleet index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/fleet');
    });
});

test('cab vehicle detail has no JS errors', function () {
    $vehicle = Vehicle::whereIsActive(1)->first() ?? Vehicle::factory()->create(['is_active' => 1]);

    $this->browse(function (Browser $browser) use ($vehicle) {
        visitAndAssertNoJsErrors($browser, "/fleet/{$vehicle->slug}");
    });
});

test('cab fares has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        visitAndAssertNoJsErrors($browser, '/fares');
    });
});
