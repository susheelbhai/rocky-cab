<?php

use App\Models\Cab\CabRoute;
use App\Models\Cab\FareEstimate;
use App\Models\Cab\Vehicle;
use App\Services\Cab\FareTable;

/**
 * Feature: rocky-cab-website, Property 8: Fare rows carry the disclaimer
 *
 * **Validates: Requirements 7.2**
 */
test('every fare row carries the configured disclaimer and a rupee amount', function () {
    mt_srand(8008);
    fake()->seed(8008);

    $disclaimer = (string) config('app.fare_disclaimer');
    expect($disclaimer)->not->toBe('');

    $table = new FareTable;
    $checkedRows = 0;

    for ($i = 0; $i < 25; $i++) {
        $vehicles = Vehicle::factory()->count(mt_rand(1, 4))->create();
        $route = CabRoute::factory()->create(['is_featured' => mt_rand(0, 1)]);

        foreach ($vehicles as $vehicle) {
            FareEstimate::factory()->create([
                'cab_route_id' => $route->id,
                'vehicle_id' => $vehicle->id,
                'amount' => mt_rand(0, 2_000_000),
            ]);
        }

        $rows = $table->forRoute($route);
        expect($rows)->toHaveCount($vehicles->count());

        foreach ($rows as $row) {
            expect($row['disclaimer'])->toBe($disclaimer)
                ->and($row['amount_formatted'])->toMatch('/^₹\d{1,3}(,\d{2})*(,\d{3})?$/');
            $checkedRows++;
        }

        foreach ($table->featuredRouteFares() as $featured) {
            foreach ($featured['fares'] as $row) {
                expect($row['disclaimer'])->toBe($disclaimer)
                    ->and($row['amount_formatted'])->toMatch('/^₹\d{1,3}(,\d{2})*(,\d{3})?$/');
                $checkedRows++;
            }
        }
    }

    expect($checkedRows)->toBeGreaterThan(50);
});
