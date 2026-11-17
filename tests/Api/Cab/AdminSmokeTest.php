<?php

use App\Models\Auth\Admin;
use App\Models\Cab\BookingEnquiry;
use App\Models\Cab\CabCity;
use App\Models\Cab\CabRoute;
use App\Models\Cab\Vehicle;

beforeEach(function () {
    $this->admin = Admin::factory()->create();
    $this->token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;
});

function adminCabGet(string $uri): \Illuminate\Testing\TestResponse
{
    return test()->withHeaders([
        'Authorization' => 'Bearer '.test()->token,
        'Accept' => 'application/json',
    ])->getJson($uri);
}

function assertAdminCabJson(\Illuminate\Testing\TestResponse $response, string $uri): void
{
    $content = $response->getContent();
    expect($content)->not->toContain('<!DOCTYPE html', "Endpoint {$uri} returned HTML");
    expect($content)->not->toContain('<html', "Endpoint {$uri} returned HTML");
    $json = json_decode($content, true);
    expect($json)->not->toBeNull("Endpoint {$uri} returned invalid JSON");
    expect($content)->not->toContain('"trace":', "Endpoint {$uri} exposed stack trace");
    expect($content)->not->toContain('/Users/', "Endpoint {$uri} exposed file paths");
    expect($content)->not->toContain('"exception":', "Endpoint {$uri} exposed exception class");
}

test('admin cab list and create endpoints return valid JSON', function (string $uri) {
    $response = adminCabGet($uri);
    $response->assertOk();
    assertAdminCabJson($response, $uri);
})->with([
    '/api/v1/admin/cab/cities',
    '/api/v1/admin/cab/cities/create',
    '/api/v1/admin/cab/routes',
    '/api/v1/admin/cab/routes/create',
    '/api/v1/admin/cab/vehicles',
    '/api/v1/admin/cab/vehicles/create',
    '/api/v1/admin/cab/enquiries',
]);

test('admin cab city show and edit return valid JSON', function () {
    $city = CabCity::factory()->create();

    foreach (["/api/v1/admin/cab/cities/{$city->id}", "/api/v1/admin/cab/cities/{$city->id}/edit"] as $uri) {
        $response = adminCabGet($uri);
        $response->assertOk();
        assertAdminCabJson($response, $uri);
    }
});

test('admin cab route show and edit return valid JSON', function () {
    $route = CabRoute::factory()->create();

    foreach (["/api/v1/admin/cab/routes/{$route->id}", "/api/v1/admin/cab/routes/{$route->id}/edit"] as $uri) {
        $response = adminCabGet($uri);
        $response->assertOk();
        assertAdminCabJson($response, $uri);
    }
});

test('admin cab vehicle show and edit return valid JSON', function () {
    $vehicle = Vehicle::factory()->create();

    foreach (["/api/v1/admin/cab/vehicles/{$vehicle->id}", "/api/v1/admin/cab/vehicles/{$vehicle->id}/edit"] as $uri) {
        $response = adminCabGet($uri);
        $response->assertOk();
        assertAdminCabJson($response, $uri);
    }
});

test('admin cab enquiry show returns valid JSON', function () {
    $enquiry = BookingEnquiry::factory()->create();
    $uri = "/api/v1/admin/cab/enquiries/{$enquiry->id}";

    $response = adminCabGet($uri);
    $response->assertOk();
    assertAdminCabJson($response, $uri);
});

test('admin cab enquiry export with a bad date returns a JSON validation error', function () {
    $uri = '/api/v1/admin/cab/enquiries/export?date_from=not-a-date';

    $response = adminCabGet($uri);
    $response->assertStatus(422);
    assertAdminCabJson($response, $uri);
});
