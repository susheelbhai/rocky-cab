<?php

use App\Enums\Cab\TripType;
use App\Models\Cab\BookingEnquiry;
use App\Models\Cab\CabCity;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Feature: rocky-cab-website, Property 2: Booking submission is stored iff valid
 *
 * **Validates: Requirements 3.2, 3.3**
 */
test('a booking enquiry is stored if and only if the payload is valid', function () {
    Event::fake();
    Notification::fake();
    RateLimiter::for('booking-enquiry', fn () => Limit::none());

    mt_srand(20260605);

    $cities = collect(range(1, 4))->map(
        fn (int $i) => CabCity::factory()->create(['slug' => 'prop-city-'.$i])
    );
    $maxCityId = $cities->max('id');
    $tripTypes = array_map(fn (TripType $t) => $t->value, TripType::cases());

    $pick = fn (array $items) => $items[mt_rand(0, count($items) - 1)];

    for ($iteration = 0; $iteration < 150; $iteration++) {
        $pickup = $cities[mt_rand(0, 3)];
        $drop = $cities->where('id', '!=', $pickup->id)->values()[mt_rand(0, 2)];

        $payload = [
            'name' => 'Rider '.mt_rand(1, 9999),
            'phone' => (string) mt_rand(6, 9).str_pad((string) mt_rand(0, 999999999), 9, '0', STR_PAD_LEFT),
            'pickup_city_id' => $pickup->id,
            'drop_city_id' => $drop->id,
            'travel_date' => now()->addDays(mt_rand(0, 30))->toDateString(),
            'travel_time' => sprintf('%02d:%02d', mt_rand(0, 23), mt_rand(0, 59)),
            'trip_type' => $pick($tripTypes),
            'message' => mt_rand(0, 1) ? 'Need a cab' : null,
        ];

        $valid = true;

        // Zero to three independent mutations per payload.
        $mutations = array_slice(
            ['missing', 'phone', 'phone_ok', 'city', 'same_city', 'trip', 'message', 'message_max'],
            0,
            8
        );
        shuffle($mutations);

        foreach (array_slice($mutations, 0, mt_rand(0, 3)) as $mutation) {
            switch ($mutation) {
                case 'missing':
                    $field = $pick(['name', 'phone', 'pickup_city_id', 'drop_city_id', 'travel_date', 'travel_time', 'trip_type']);
                    unset($payload[$field]);
                    $valid = false;
                    break;
                case 'phone':
                    $payload['phone'] = $pick(['12345', '5876543210', '98765abcde', '98765432101', '+9198765', '']);
                    $valid = false;
                    break;
                case 'phone_ok':
                    $payload['phone'] = $pick(['+91 98765 43210', '98765-43210', '+919876543210']);
                    break;
                case 'city':
                    $payload['pickup_city_id'] = $maxCityId + mt_rand(1, 500);
                    $valid = false;
                    break;
                case 'same_city':
                    $payload['drop_city_id'] = $payload['pickup_city_id'] ?? $pickup->id;
                    $payload['pickup_city_id'] = $payload['drop_city_id'];
                    $valid = false;
                    break;
                case 'trip':
                    $payload['trip_type'] = $pick(['teleport', '', 'OUTSTATION', 'bike']);
                    $valid = false;
                    break;
                case 'message':
                    $payload['message'] = str_repeat('x', mt_rand(1001, 1500));
                    $valid = false;
                    break;
                case 'message_max':
                    $payload['message'] = str_repeat('y', 1000);
                    break;
            }
        }

        // A mutation may overwrite another one; recompute validity from the final payload.
        $valid = isBookingPayloadValid($payload, $cities->pluck('id')->all(), $tripTypes);

        $before = BookingEnquiry::count();
        $response = $this->postJson(route('cab.booking.store'), $payload);
        $after = BookingEnquiry::count();

        if ($valid) {
            expect($response->status())->toBeLessThan(400, json_encode($payload));
            expect($after)->toBe($before + 1, json_encode($payload));
        } else {
            expect($response->status())->toBe(422, json_encode($payload));
            expect($after)->toBe($before, json_encode($payload));
        }
    }
});

/**
 * Independent oracle for the BookingEnquiryRequest rules.
 *
 * @param  array<string, mixed>  $p
 * @param  array<int, int>  $cityIds
 * @param  array<int, string>  $tripTypes
 */
function isBookingPayloadValid(array $p, array $cityIds, array $tripTypes): bool
{
    foreach (['name', 'phone', 'pickup_city_id', 'drop_city_id', 'travel_date', 'travel_time', 'trip_type'] as $field) {
        if (! isset($p[$field]) || $p[$field] === '') {
            return false;
        }
    }

    $phone = str_replace([' ', '-'], '', (string) $p['phone']);
    if (! preg_match('/^(\+91)?[6-9][0-9]{9}$/', $phone)) {
        return false;
    }

    if (! in_array($p['pickup_city_id'], $cityIds, true) || ! in_array($p['drop_city_id'], $cityIds, true)) {
        return false;
    }

    if ($p['pickup_city_id'] === $p['drop_city_id']) {
        return false;
    }

    if (! in_array($p['trip_type'], $tripTypes, true)) {
        return false;
    }

    return ! (isset($p['message']) && mb_strlen($p['message']) > 1000);
}
