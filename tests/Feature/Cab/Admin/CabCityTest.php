<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Models\Auth\Admin;
use App\Models\Cab\BookingEnquiry;
use App\Models\Cab\CabCity;
use App\Models\Cab\CabRoute;
use Illuminate\Http\Request;

beforeEach(function () {
    $this->admin = Admin::first() ?? Admin::factory()->create();
});

function cabCityInertiaGet(string $uri): Illuminate\Testing\TestResponse
{
    $version = app(HandleInertiaRequests::class)->version(Request::create('/'));

    return test()->actingAs(test()->admin, 'admin')->get($uri, array_filter([
        'X-Inertia' => 'true',
        'X-Inertia-Version' => $version,
    ]));
}

test('city index, create, show and edit return data', function () {
    $city = CabCity::factory()->create();

    cabCityInertiaGet(route('admin.cab.cities.index'))->assertOk()->assertJsonPath('component', 'cab/admin/cities/index');
    cabCityInertiaGet(route('admin.cab.cities.create'))->assertOk()->assertJsonPath('component', 'cab/admin/cities/create');
    cabCityInertiaGet(route('admin.cab.cities.show', $city->id))->assertOk()->assertJsonPath('props.data.name', $city->name);
    cabCityInertiaGet(route('admin.cab.cities.edit', $city->id))->assertOk()->assertJsonPath('props.data.id', $city->id);
});

test('guests cannot reach the city admin', function () {
    $this->get(route('admin.cab.cities.index'))->assertRedirect();
});

test('admin can create a city with an auto slug', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.cab.cities.store'), ['name' => 'Gaya Junction', 'sort_order' => 3])
        ->assertRedirect(route('admin.cab.cities.index'));

    $city = CabCity::where('name', 'Gaya Junction')->first();
    expect($city->slug)->toBe('gaya-junction')
        ->and($city->sort_order)->toBe(3)
        ->and((int) $city->is_active)->toBe(1);
});

test('city create validates required name and unique slug', function () {
    $existing = CabCity::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.cities.store'), ['slug' => 'bad slug!'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'slug']);

    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.cities.store'), ['name' => 'X', 'slug' => $existing->slug])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['slug']);
});

test('admin can update a city and keep its own slug', function () {
    $city = CabCity::factory()->create(['name' => 'Old']);

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.cab.cities.update', $city->id), ['name' => 'New', 'slug' => $city->slug, 'is_active' => 0])
        ->assertRedirect(route('admin.cab.cities.index'));

    $city->refresh();
    expect($city->name)->toBe('New')->and((int) $city->is_active)->toBe(0);
});

test('admin can delete an unused city', function () {
    $city = CabCity::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->delete(route('admin.cab.cities.destroy', $city->id))
        ->assertRedirect(route('admin.cab.cities.index'));

    expect(CabCity::find($city->id))->toBeNull();
});

function cabCityApiDelete(int $cityId): Illuminate\Testing\TestResponse
{
    $token = test()->admin->createToken('admin-token', ['role:admin'])->plainTextToken;

    return test()->withHeaders(['Authorization' => 'Bearer '.$token, 'Accept' => 'application/json'])
        ->deleteJson(route('api.admin.cab.cities.destroy', $cityId));
}

test('city delete is blocked with 422 when it has routes', function () {
    $route = CabRoute::factory()->create();

    foreach ([$route->pickup_city_id, $route->drop_city_id] as $cityId) {
        cabCityApiDelete($cityId)->assertStatus(422)->assertJsonPath('success', false);
        expect(CabCity::find($cityId))->not->toBeNull();
    }
});

test('city delete is blocked with 422 when it has enquiries', function () {
    $enquiry = BookingEnquiry::factory()->create();

    cabCityApiDelete($enquiry->pickup_city_id)->assertStatus(422);

    expect(CabCity::find($enquiry->pickup_city_id))->not->toBeNull();
});

test('web city delete with dependants keeps the city and flashes an error', function () {
    $route = CabRoute::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->from(route('admin.cab.cities.index'))
        ->delete(route('admin.cab.cities.destroy', $route->pickup_city_id))
        ->assertRedirect(route('admin.cab.cities.index'))
        ->assertSessionHas('error');

    expect(CabCity::find($route->pickup_city_id))->not->toBeNull();
});

test('city reorder sets sort_order by position and validates ids', function () {
    [$a, $b, $c] = CabCity::factory()->count(3)->create();

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.cab.cities.reorder'), ['ids' => [$c->id, $a->id, $b->id]])
        ->assertRedirect();

    expect($c->fresh()->sort_order)->toBe(0)
        ->and($a->fresh()->sort_order)->toBe(1)
        ->and($b->fresh()->sort_order)->toBe(2);

    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.cities.reorder'), ['ids' => [999999]])
        ->assertStatus(422);
});
