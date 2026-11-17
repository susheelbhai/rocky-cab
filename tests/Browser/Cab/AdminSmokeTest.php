<?php

use App\Models\Auth\Admin;
use App\Models\Cab\BookingEnquiry;
use App\Models\Cab\CabCity;
use App\Models\Cab\CabRoute;
use App\Models\Cab\Vehicle;
use Laravel\Dusk\Browser;

beforeEach(function () {
    $this->admin = Admin::first() ?? Admin::factory()->create();
});

test('admin cab cities pages have no JS errors', function () {
    $city = CabCity::first() ?? CabCity::factory()->create();
    $this->browse(function (Browser $browser) use ($city) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/cab/cities');
        visitAndAssertNoJsErrors($browser, '/admin/cab/cities/create');
        visitAndAssertNoJsErrors($browser, "/admin/cab/cities/{$city->id}");
        visitAndAssertNoJsErrors($browser, "/admin/cab/cities/{$city->id}/edit");
    });
});

test('admin cab routes pages have no JS errors', function () {
    $route = CabRoute::first() ?? CabRoute::factory()->create();
    $this->browse(function (Browser $browser) use ($route) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/cab/routes');
        visitAndAssertNoJsErrors($browser, '/admin/cab/routes/create');
        visitAndAssertNoJsErrors($browser, "/admin/cab/routes/{$route->id}");
        visitAndAssertNoJsErrors($browser, "/admin/cab/routes/{$route->id}/edit");
    });
});

test('admin cab vehicles pages have no JS errors', function () {
    $vehicle = Vehicle::first() ?? Vehicle::factory()->create();
    $this->browse(function (Browser $browser) use ($vehicle) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/cab/vehicles');
        visitAndAssertNoJsErrors($browser, '/admin/cab/vehicles/create');
        visitAndAssertNoJsErrors($browser, "/admin/cab/vehicles/{$vehicle->id}");
        visitAndAssertNoJsErrors($browser, "/admin/cab/vehicles/{$vehicle->id}/edit");
    });
});

test('admin cab enquiries pages have no JS errors', function () {
    $enquiry = BookingEnquiry::first() ?? BookingEnquiry::factory()->create();
    $this->browse(function (Browser $browser) use ($enquiry) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/cab/enquiries');
        visitAndAssertNoJsErrors($browser, "/admin/cab/enquiries/{$enquiry->id}");
    });
});

test('admin general settings page has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/setting/general');
    });
});
