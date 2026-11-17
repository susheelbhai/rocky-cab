<?php

use App\Enums\Cab\VehicleCategory;
use App\Models\Cab\Vehicle;

/**
 * Feature: rocky-cab-website, Property 7: Vehicle category filter
 *
 * **Validates: Requirements 5.2**
 */
function vehicleFilterFetchIds(string $category): array
{
    $ids = [];
    $page = 1;

    do {
        $response = test()->getJson(route('cab.fleet.index', ['category' => $category, 'page' => $page]));
        $response->assertOk();

        foreach ($response->json('data') as $row) {
            expect($row['category'])->toBe($category);
            $ids[] = $row['id'];
        }

        $last = (int) $response->json('last_page');
        $page++;
    } while ($page <= $last);

    sort($ids);

    return $ids;
}

test('category filter returns exactly the active vehicles of that category', function () {
    mt_srand(20260522);
    $categories = VehicleCategory::cases();
    $counter = 0;

    for ($iteration = 0; $iteration < 25; $iteration++) {
        Vehicle::query()->delete();

        $vehicles = [];
        $count = mt_rand(0, 30);
        for ($i = 0; $i < $count; $i++) {
            $n = ++$counter;
            $vehicles[] = Vehicle::factory()->create([
                'name' => "Vehicle {$n}",
                'slug' => "vehicle-{$n}",
                'category' => $categories[mt_rand(0, count($categories) - 1)]->value,
                'is_active' => mt_rand(0, 3) > 0 ? 1 : 0,
                'sort_order' => mt_rand(0, 5),
            ]);
        }

        foreach ($categories as $category) {
            $expected = collect($vehicles)
                ->filter(fn (Vehicle $v) => $v->category === $category->value && (int) $v->is_active === 1)
                ->pluck('id')
                ->sort()
                ->values()
                ->all();

            expect(vehicleFilterFetchIds($category->value))
                ->toBe($expected, "category [{$category->value}] iteration {$iteration}");
        }
    }
});

test('invalid category value yields a validation error', function () {
    mt_srand(20260523);
    $invalid = ['bus', 'SEDAN', 'tempo traveller', '123', 'sedan,suv', '%', "' OR 1=1"];

    for ($i = 0; $i < 15; $i++) {
        $invalid[] = 'x'.bin2hex(random_bytes(mt_rand(1, 6)));
    }

    foreach ($invalid as $value) {
        $this->getJson(route('cab.fleet.index', ['category' => $value]))
            ->assertStatus(422)
            ->assertJsonValidationErrors('category');
    }

    $this->getJson(route('cab.fleet.index', ['category' => ['sedan']]))
        ->assertStatus(422)
        ->assertJsonValidationErrors('category');
});
