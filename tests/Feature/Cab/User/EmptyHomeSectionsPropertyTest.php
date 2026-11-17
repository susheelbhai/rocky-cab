<?php

use App\Models\Cab\CabRoute;
use App\Models\Cab\Vehicle;
use App\Services\Cab\HomeCabData;

/**
 * Feature: rocky-cab-website, Property 13: Empty home sections are omitted
 *
 * **Validates: Requirements 2.5**
 */
test('home sections are present iff their source is non-empty and booking is always present', function () {
    mt_srand(13013);
    fake()->seed(13013);

    $originalTrust = config('app.cab_trust_points');

    for ($i = 0; $i < 30; $i++) {
        CabRoute::query()->delete();
        Vehicle::query()->delete();

        $hasRoute = (bool) mt_rand(0, 1);
        $hasVehicle = (bool) mt_rand(0, 1);
        $hasTrust = (bool) mt_rand(0, 1);

        // Noise rows that must not count: inactive or non-featured.
        CabRoute::factory()->create(['is_featured' => 1, 'is_active' => 0]);
        CabRoute::factory()->create(['is_featured' => 0, 'is_active' => 1]);
        Vehicle::factory()->create(['is_featured' => 1, 'is_active' => 0]);
        Vehicle::factory()->create(['is_featured' => 0, 'is_active' => 1]);

        if ($hasRoute) {
            CabRoute::factory()->count(mt_rand(1, 3))->create(['is_featured' => 1, 'is_active' => 1]);
        }
        if ($hasVehicle) {
            Vehicle::factory()->count(mt_rand(1, 3))->create(['is_featured' => 1, 'is_active' => 1]);
        }

        config(['app.cab_trust_points' => $hasTrust
            ? [['title' => fake()->words(2, true), 'description' => fake()->sentence()]]
            : []]);

        $data = app(HomeCabData::class)->build();

        expect($data)->toHaveKey('booking')
            ->and(array_key_exists('popular_routes', $data))->toBe($hasRoute)
            ->and(array_key_exists('fleet', $data))->toBe($hasVehicle)
            ->and(array_key_exists('trust', $data))->toBe($hasTrust);
    }

    config(['app.cab_trust_points' => $originalTrust]);
});
