<?php

use App\Models\Cab\CabCity;
use Carbon\CarbonImmutable;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;

/**
 * Feature: rocky-cab-website, Property 3: Travel date boundary
 *
 * **Validates: Requirements 3.4**
 */
test('travel date is accepted iff it is today or later', function () {
    mt_srand(20260521);
    Event::fake();
    Notification::fake();
    $this->withoutMiddleware(ThrottleRequests::class);

    $today = CarbonImmutable::parse('2026-05-21 10:30:00');
    CarbonImmutable::setTestNow($today);
    \Illuminate\Support\Carbon::setTestNow($today);

    $pickup = CabCity::factory()->create();
    $drop = CabCity::factory()->create();

    // Fixed boundary offsets plus random offsets from far past to far future.
    $offsets = [-1, 0, 1, -2, 2, -365, 365];
    for ($i = 0; $i < 60; $i++) {
        $offsets[] = mt_rand(-800, 800);
    }

    foreach ($offsets as $offset) {
        $date = $today->addDays($offset)->format('Y-m-d');

        $response = $this->postJson(route('cab.booking.store'), [
            'name' => 'Test Rider',
            'phone' => '9876543210',
            'pickup_city_id' => $pickup->id,
            'drop_city_id' => $drop->id,
            'travel_date' => $date,
            'travel_time' => '09:30',
            'trip_type' => 'outstation',
        ]);

        if ($offset >= 0) {
            expect($response->status())->not->toBe(422, "date {$date} (offset {$offset}) should be accepted");
        } else {
            $response->assertStatus(422);
            $response->assertJsonValidationErrors('travel_date');
        }
    }

    CarbonImmutable::setTestNow();
    \Illuminate\Support\Carbon::setTestNow();
});
