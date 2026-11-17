<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Models\Auth\Admin;
use App\Models\Cab\CabCity;
use App\Models\Cab\CabRoute;
use App\Models\Cab\FareEstimate;
use App\Models\Cab\Vehicle;
use Illuminate\Http\Request;

beforeEach(function () {
    $this->admin = Admin::first() ?? Admin::factory()->create();
});

function cabRouteInertiaGet(string $uri): Illuminate\Testing\TestResponse
{
    $version = app(HandleInertiaRequests::class)->version(Request::create('/'));

    return test()->actingAs(test()->admin, 'admin')->get($uri, array_filter([
        'X-Inertia' => 'true',
        'X-Inertia-Version' => $version,
    ]));
}

function cabRoutePayload(array $overrides = []): array
{
    return array_merge([
        'pickup_city_id' => CabCity::factory()->create(['name' => 'Patna'])->id,
        'drop_city_id' => CabCity::factory()->create(['name' => 'Gaya'])->id,
        'distance_km' => 100,
        'duration_minutes' => 150,
        'starting_fare' => 2500,
        'description' => 'A comfortable ride.',
    ], $overrides);
}

test('route index, create, show and edit return data', function () {
    $route = CabRoute::factory()->create();

    cabRouteInertiaGet(route('admin.cab.routes.index'))->assertOk()->assertJsonPath('component', 'cab/admin/routes/index');
    cabRouteInertiaGet(route('admin.cab.routes.create'))->assertOk()->assertJsonPath('component', 'cab/admin/routes/create');
    cabRouteInertiaGet(route('admin.cab.routes.show', $route->id))->assertOk()->assertJsonPath('props.data.id', $route->id);
    cabRouteInertiaGet(route('admin.cab.routes.edit', $route->id))->assertOk()->assertJsonPath('props.data.id', $route->id);
});

test('admin can create a route with a generated slug', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.cab.routes.store'), cabRoutePayload())
        ->assertRedirect(route('admin.cab.routes.index'));

    $route = CabRoute::first();
    expect($route->slug)->toBe('patna-to-gaya')->and((int) $route->is_active)->toBe(1);
});

test('route create validates required fields', function () {
    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.routes.store'), [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['pickup_city_id', 'drop_city_id', 'distance_km', 'duration_minutes', 'starting_fare', 'description']);
});

test('route rejects same pickup and drop, unknown city and duplicate pair', function () {
    $payload = cabRoutePayload();

    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.routes.store'), array_merge($payload, ['drop_city_id' => $payload['pickup_city_id']]))
        ->assertStatus(422)->assertJsonValidationErrors(['drop_city_id']);

    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.routes.store'), array_merge($payload, ['pickup_city_id' => 999999]))
        ->assertStatus(422)->assertJsonValidationErrors(['pickup_city_id']);

    $this->actingAs($this->admin, 'admin')->postJson(route('admin.cab.routes.store'), $payload)->assertRedirect();
    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.routes.store'), $payload)
        ->assertStatus(422)->assertJsonValidationErrors(['drop_city_id']);
});

test('route rejects non-positive distance and negative fare', function () {
    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.routes.store'), cabRoutePayload(['distance_km' => 0, 'starting_fare' => -1]))
        ->assertStatus(422)->assertJsonValidationErrors(['distance_km', 'starting_fare']);
});

test('admin can update a route', function () {
    $route = CabRoute::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.cab.routes.update', $route->id), [
            'pickup_city_id' => $route->pickup_city_id,
            'drop_city_id' => $route->drop_city_id,
            'distance_km' => 321,
            'duration_minutes' => 400,
            'starting_fare' => 9000,
            'description' => 'Updated',
            'slug' => $route->slug,
        ])
        ->assertRedirect(route('admin.cab.routes.index'));

    expect($route->fresh()->distance_km)->toBe(321)->and($route->fresh()->description)->toBe('Updated');
});

test('admin can delete a route', function () {
    $route = CabRoute::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->delete(route('admin.cab.routes.destroy', $route->id))
        ->assertRedirect(route('admin.cab.routes.index'));

    expect(CabRoute::find($route->id))->toBeNull();
});

test('route reorder sets sort_order by position', function () {
    [$a, $b, $c] = CabRoute::factory()->count(3)->create();

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.cab.routes.reorder'), ['ids' => [$b->id, $c->id, $a->id]])
        ->assertRedirect();

    expect($b->fresh()->sort_order)->toBe(0)
        ->and($c->fresh()->sort_order)->toBe(1)
        ->and($a->fresh()->sort_order)->toBe(2);

    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.routes.reorder'), [])
        ->assertStatus(422);
});

test('fare sync inserts new fares and updates existing ones without duplicates', function () {
    $route = CabRoute::factory()->create();
    [$v1, $v2] = Vehicle::factory()->count(2)->create();
    FareEstimate::factory()->create(['cab_route_id' => $route->id, 'vehicle_id' => $v1->id, 'amount' => 1000]);

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.cab.routes.fares.sync', $route->id), ['fares' => [
            ['vehicle_id' => $v1->id, 'amount' => 1800],
            ['vehicle_id' => $v2->id, 'amount' => 2600],
        ]])
        ->assertRedirect();

    expect(FareEstimate::where('cab_route_id', $route->id)->count())->toBe(2)
        ->and(FareEstimate::where('cab_route_id', $route->id)->where('vehicle_id', $v1->id)->value('amount'))->toBe(1800)
        ->and(FareEstimate::where('cab_route_id', $route->id)->where('vehicle_id', $v2->id)->value('amount'))->toBe(2600);

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.cab.routes.fares.sync', $route->id), ['fares' => [['vehicle_id' => $v1->id, 'amount' => 1900]]])
        ->assertRedirect();

    expect(FareEstimate::where('cab_route_id', $route->id)->count())->toBe(2)
        ->and(FareEstimate::where('cab_route_id', $route->id)->where('vehicle_id', $v1->id)->value('amount'))->toBe(1900);
});

test('fare sync validates vehicles, amounts and duplicates', function () {
    $route = CabRoute::factory()->create();
    $vehicle = Vehicle::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->putJson(route('admin.cab.routes.fares.sync', $route->id), [])
        ->assertStatus(422)->assertJsonValidationErrors(['fares']);

    $this->actingAs($this->admin, 'admin')
        ->putJson(route('admin.cab.routes.fares.sync', $route->id), ['fares' => [['vehicle_id' => 999999, 'amount' => -5]]])
        ->assertStatus(422)->assertJsonValidationErrors(['fares.0.vehicle_id', 'fares.0.amount']);

    $this->actingAs($this->admin, 'admin')
        ->putJson(route('admin.cab.routes.fares.sync', $route->id), ['fares' => [
            ['vehicle_id' => $vehicle->id, 'amount' => 1],
            ['vehicle_id' => $vehicle->id, 'amount' => 2],
        ]])
        ->assertStatus(422);

    expect(FareEstimate::count())->toBe(0);
});
