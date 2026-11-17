<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Models\Auth\Admin;
use App\Models\Cab\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->admin = Admin::first() ?? Admin::factory()->create();
});

function cabVehicleInertiaGet(string $uri): Illuminate\Testing\TestResponse
{
    $version = app(HandleInertiaRequests::class)->version(Request::create('/'));

    return test()->actingAs(test()->admin, 'admin')->get($uri, array_filter([
        'X-Inertia' => 'true',
        'X-Inertia-Version' => $version,
    ]));
}

function cabVehiclePayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Toyota Innova',
        'category' => 'suv',
        'seats' => 7,
        'rate_per_km' => 18,
        'features' => ['Music System'],
    ], $overrides);
}

test('vehicle index, create, show and edit return data', function () {
    $vehicle = Vehicle::factory()->create();

    cabVehicleInertiaGet(route('admin.cab.vehicles.index'))->assertOk()->assertJsonPath('component', 'cab/admin/vehicles/index');
    cabVehicleInertiaGet(route('admin.cab.vehicles.create'))->assertOk()->assertJsonPath('component', 'cab/admin/vehicles/create');
    cabVehicleInertiaGet(route('admin.cab.vehicles.show', $vehicle->id))->assertOk()->assertJsonPath('props.data.name', $vehicle->name);
    cabVehicleInertiaGet(route('admin.cab.vehicles.edit', $vehicle->id))->assertOk()->assertJsonPath('props.data.id', $vehicle->id);
});

test('admin can create a vehicle with an auto slug', function () {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.cab.vehicles.store'), cabVehiclePayload())
        ->assertRedirect(route('admin.cab.vehicles.index'));

    $vehicle = Vehicle::where('name', 'Toyota Innova')->first();
    expect($vehicle->slug)->toBe('toyota-innova')
        ->and($vehicle->seats)->toBe(7)
        ->and($vehicle->features)->toBe(['Music System']);
});

test('vehicle create validates required fields and category', function () {
    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.vehicles.store'), [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'category', 'seats', 'rate_per_km']);

    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.vehicles.store'), cabVehiclePayload(['category' => 'rocket', 'seats' => 0]))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['category', 'seats']);
});

test('admin can update and delete a vehicle', function () {
    $vehicle = Vehicle::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.cab.vehicles.update', $vehicle->id), cabVehiclePayload(['name' => 'Renamed', 'slug' => $vehicle->slug]))
        ->assertRedirect(route('admin.cab.vehicles.index'));
    expect($vehicle->fresh()->name)->toBe('Renamed');

    $this->actingAs($this->admin, 'admin')
        ->delete(route('admin.cab.vehicles.destroy', $vehicle->id))
        ->assertRedirect(route('admin.cab.vehicles.index'));
    expect(Vehicle::find($vehicle->id))->toBeNull();
});

test('vehicle accepts jpeg, png and webp images', function (string $name) {
    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.cab.vehicles.store'), cabVehiclePayload([
            'name' => 'Car '.$name,
            'image' => UploadedFile::fake()->image($name, 100, 100),
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.cab.vehicles.index'));

    expect(Vehicle::where('name', 'Car '.$name)->first()->getMedia('image'))->toHaveCount(1);
})->with(['a.jpg', 'a.png', 'a.webp']);

test('vehicle rejects non-allowed image types and oversize images', function () {
    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.vehicles.store'), cabVehiclePayload(['image' => UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf')]))
        ->assertStatus(422)->assertJsonValidationErrors(['image']);

    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.vehicles.store'), cabVehiclePayload(['image' => UploadedFile::fake()->image('a.gif')]))
        ->assertStatus(422)->assertJsonValidationErrors(['image']);

    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.vehicles.store'), cabVehiclePayload(['image' => UploadedFile::fake()->image('big.jpg')->size(5121)]))
        ->assertStatus(422)->assertJsonValidationErrors(['image']);

    expect(Vehicle::count())->toBe(0);
});

test('vehicle accepts an image at the 5120 KB limit', function () {
    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.vehicles.store'), cabVehiclePayload(['image' => UploadedFile::fake()->image('ok.jpg')->size(5120)]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.cab.vehicles.index'));
});

test('vehicle gallery ignores existing url strings from the edit form', function () {
    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.vehicles.store'), cabVehiclePayload(['gallery' => ['https://example.com/existing.jpg']]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.cab.vehicles.index'));
});

test('vehicle gallery files follow the same image rules', function () {
    $this->actingAs($this->admin, 'admin')
        ->postJson(route('admin.cab.vehicles.store'), cabVehiclePayload(['gallery' => [UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')]]))
        ->assertStatus(422)->assertJsonValidationErrors(['gallery.0']);
});

test('update with an existing image URL string does not fail validation', function () {
    $vehicle = Vehicle::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->put(route('admin.cab.vehicles.update', $vehicle->id), cabVehiclePayload([
            'slug' => $vehicle->slug,
            'image' => 'https://example.com/storage/existing.jpg',
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.cab.vehicles.index'));
});

test('vehicle reorder sets sort_order by position', function () {
    [$a, $b, $c] = Vehicle::factory()->count(3)->create();

    $this->actingAs($this->admin, 'admin')
        ->post(route('admin.cab.vehicles.reorder'), ['ids' => [$c->id, $b->id, $a->id]])
        ->assertRedirect();

    expect($c->fresh()->sort_order)->toBe(0)
        ->and($b->fresh()->sort_order)->toBe(1)
        ->and($a->fresh()->sort_order)->toBe(2);
});
