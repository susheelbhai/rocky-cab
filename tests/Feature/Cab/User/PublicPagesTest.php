<?php

use App\Enums\Cab\VehicleCategory;
use App\Models\Cab\CabCity;
use App\Models\Cab\CabRoute;
use App\Models\Cab\FareEstimate;
use App\Models\Cab\Vehicle;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => $this->withoutVite());

function publicPagesRoute(string $pickup, string $drop, array $attributes = []): CabRoute
{
    return CabRoute::factory()->create($attributes + [
        'pickup_city_id' => CabCity::factory()->create(['name' => $pickup])->id,
        'drop_city_id' => CabCity::factory()->create(['name' => $drop])->id,
    ]);
}

test('routes index lists active routes only', function () {
    $active = publicPagesRoute('Patna', 'Gaya', ['slug' => 'patna-to-gaya']);
    publicPagesRoute('Ranchi', 'Purnia', ['slug' => 'ranchi-to-purnia', 'is_active' => 0]);

    $this->get(route('cab.routes.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('cab/user/routes/index', false)
            ->has('data.data', 1)
            ->where('data.data.0.slug', $active->slug)
            ->where('data.data.0.title', 'Patna to Gaya'));
});

test('routes search returns only matching routes', function () {
    publicPagesRoute('Patna', 'Gaya', ['slug' => 'patna-to-gaya']);
    publicPagesRoute('Ranchi', 'Purnia', ['slug' => 'ranchi-to-purnia']);

    $this->get(route('cab.routes.index', ['q' => 'purnia']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('data.data', 1)
            ->where('data.data.0.slug', 'ranchi-to-purnia')
            ->where('filters.q', 'purnia'));
});

test('routes search with no match returns the empty state', function () {
    publicPagesRoute('Patna', 'Gaya');

    $this->get(route('cab.routes.index', ['q' => 'Nowhereville']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('data.data', 0)
            ->where('emptyState.message', 'No routes match "Nowhereville".')
            ->has('emptyState.cta_label')
            ->has('emptyState.cta_url'));
});

test('route detail shows fare rows with formatted amounts', function () {
    $route = publicPagesRoute('Patna', 'Gaya', ['slug' => 'patna-to-gaya']);
    $sedan = Vehicle::factory()->create(['name' => 'Dzire Sedan', 'category' => VehicleCategory::Sedan->value]);
    $inactive = Vehicle::factory()->create(['is_active' => 0]);
    FareEstimate::factory()->create(['cab_route_id' => $route->id, 'vehicle_id' => $sedan->id, 'amount' => 5000]);
    FareEstimate::factory()->create(['cab_route_id' => $route->id, 'vehicle_id' => $inactive->id, 'amount' => 9000]);

    $this->get(route('cab.routes.show', $route->slug))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('cab/user/routes/show', false)
            ->where('data.title', 'Patna to Gaya')
            ->has('fareRows', 1)
            ->where('fareRows.0.vehicle', 'Dzire Sedan')
            ->where('fareRows.0.amount_formatted', '₹5,000')
            ->where('booking.defaults.cab_route_id', $route->id)
            ->has('whatsappMessage'));
});

test('route detail returns 404 for an inactive or unknown slug', function () {
    $inactive = publicPagesRoute('Patna', 'Gaya', ['slug' => 'inactive-route', 'is_active' => 0]);

    $this->get(route('cab.routes.show', $inactive->slug))->assertNotFound();
    $this->get(route('cab.routes.show', 'does-not-exist'))->assertNotFound();
});

test('fleet index lists active vehicles and detail shows specs', function () {
    $vehicle = Vehicle::factory()->create(['slug' => 'innova', 'name' => 'Innova Crysta', 'category' => VehicleCategory::Suv->value]);
    Vehicle::factory()->create(['is_active' => 0]);

    $this->get(route('cab.fleet.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('cab/user/fleet/index', false)
            ->has('data.data', 1)
            ->where('data.data.0.slug', 'innova'));

    $this->get(route('cab.fleet.show', $vehicle->slug))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('cab/user/fleet/show', false)
            ->where('data.name', 'Innova Crysta')
            ->has('data.specs')
            ->where('booking.defaults.vehicle_id', $vehicle->id));
});

test('fleet detail returns 404 for an inactive slug', function () {
    $vehicle = Vehicle::factory()->create(['slug' => 'retired', 'is_active' => 0]);

    $this->get(route('cab.fleet.show', $vehicle->slug))->assertNotFound();
});

test('fleet category filter returns only that category', function () {
    Vehicle::factory()->create(['slug' => 'suv-one', 'category' => VehicleCategory::Suv->value]);
    Vehicle::factory()->create(['slug' => 'sedan-one', 'category' => VehicleCategory::Sedan->value]);

    $this->get(route('cab.fleet.index', ['category' => 'suv']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('data.data', 1)
            ->where('data.data.0.slug', 'suv-one')
            ->where('filters.category', 'suv'));
});

test('fares page shows per-km rates and featured route fares with the disclaimer', function () {
    config(['app.fare_disclaimer' => 'Fares are indicative.']);
    $vehicle = Vehicle::factory()->create(['rate_per_km' => 12]);
    $featured = publicPagesRoute('Patna', 'Gaya', ['is_featured' => 1]);
    publicPagesRoute('Ranchi', 'Purnia', ['is_featured' => 0]);
    FareEstimate::factory()->create(['cab_route_id' => $featured->id, 'vehicle_id' => $vehicle->id, 'amount' => 2500]);

    $this->get(route('cab.fares'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('cab/user/fares/index', false)
            ->has('perKmRates', 1)
            ->has('routeFares', 1)
            ->where('routeFares.0.title', 'Patna to Gaya')
            ->where('routeFares.0.fares.0.amount_formatted', '₹2,500')
            ->where('routeFares.0.fares.0.disclaimer', 'Fares are indicative.')
            ->where('disclaimer', 'Fares are indicative.'));
});

test('sitemap includes active routes and vehicles and excludes inactive ones', function () {
    config(['features.cab' => true]);
    publicPagesRoute('Patna', 'Gaya', ['slug' => 'active-route']);
    publicPagesRoute('Ranchi', 'Purnia', ['slug' => 'inactive-route', 'is_active' => 0]);
    Vehicle::factory()->create(['slug' => 'active-vehicle']);
    Vehicle::factory()->create(['slug' => 'inactive-vehicle', 'is_active' => 0]);

    $xml = $this->get(route('sitemap'))->assertOk()->getContent();

    expect($xml)->toContain(route('cab.routes.show', 'active-route'))
        ->toContain(route('cab.fleet.show', 'active-vehicle'))
        ->toContain(route('cab.routes.index'))
        ->toContain(route('cab.fares'))
        ->not->toContain('inactive-route')
        ->not->toContain('inactive-vehicle');
});

test('home payload includes cab sections when the cab feature is on', function () {
    config(['features.cab' => true]);

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('cab.booking')
            ->has('cab.how_it_works')
            ->has('cab.cta'));
});

test('home payload has no cab sections when the cab feature is off', function () {
    config(['features.cab' => false]);

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('cab', []));
});

test('the json api returns the same route list as the inertia page', function () {
    publicPagesRoute('Patna', 'Gaya', ['slug' => 'patna-to-gaya']);
    publicPagesRoute('Ranchi', 'Purnia', ['slug' => 'ranchi-to-purnia']);

    $inertiaSlugs = collect(
        $this->get(route('cab.routes.index'))->viewData('page')['props']['data']['data']
    )->pluck('slug')->all();

    $json = $this->getJson(route('api.cab.routes.index'))->assertOk();

    expect(collect($json->json('data'))->pluck('slug')->all())->toBe($inertiaSlugs);
});
