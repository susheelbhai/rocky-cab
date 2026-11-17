<?php

use App\Enums\Cab\TripType;
use App\Models\Cab\CabCity;
use App\Models\Cab\CabRoute;
use App\Models\Cab\Vehicle;

beforeEach(function () {
    $this->cabRoute = CabRoute::factory()->create(['is_active' => 1]);
    $this->vehicle = Vehicle::factory()->create(['is_active' => 1]);
});

function userCabGet(string $uri): \Illuminate\Testing\TestResponse
{
    return test()->withHeaders(['Accept' => 'application/json'])->getJson($uri);
}

function userCabPost(string $uri, array $data): \Illuminate\Testing\TestResponse
{
    return test()->withHeaders(['Accept' => 'application/json'])->postJson($uri, $data);
}

function assertUserCabJson(\Illuminate\Testing\TestResponse $response, string $uri): void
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

test('user cab GET endpoints return valid JSON', function (string $uri) {
    $uri = str_replace(
        ['{route}', '{vehicle}'],
        [$this->cabRoute->slug, $this->vehicle->slug],
        $uri
    );

    assertUserCabJson(userCabGet($uri), $uri);
})->with([
    '/api/v1/user/routes',
    '/api/v1/user/routes/{route}',
    '/api/v1/user/fleet',
    '/api/v1/user/fleet/{vehicle}',
    '/api/v1/user/fares',
    '/api/v1/user/async-search/cities?q=a',
    '/api/v1/user/async-search/vehicles?q=a',
]);

test('user cab booking enquiry returns valid JSON for a valid payload', function () {
    $uri = '/api/v1/user/booking-enquiry';
    $payload = [
        'name' => 'Asha Verma',
        'phone' => '9876543210',
        'pickup_city_id' => CabCity::factory()->create()->id,
        'drop_city_id' => CabCity::factory()->create()->id,
        'travel_date' => now()->addDays(3)->toDateString(),
        'travel_time' => '09:30',
        'trip_type' => TripType::Outstation->value,
    ];

    assertUserCabJson(userCabPost($uri, $payload), $uri);
});

test('user cab booking enquiry returns valid JSON for an invalid payload', function () {
    $uri = '/api/v1/user/booking-enquiry';

    $response = userCabPost($uri, []);

    $response->assertStatus(422);
    assertUserCabJson($response, $uri);
});
