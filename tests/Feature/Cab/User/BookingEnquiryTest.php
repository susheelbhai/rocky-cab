<?php

use App\Enums\Cab\TripType;
use App\Events\Cab\BookingEnquirySubmitted;
use App\Models\Auth\Admin;
use App\Models\Cab\BookingEnquiry;
use App\Models\Cab\CabCity;
use App\Notifications\Cab\BookingEnquirySubmittedNotificationForAdmin;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;

/**
 * @return array<string, mixed>
 */
function bookingEnquiryPayload(array $overrides = []): array
{
    $pickup = CabCity::factory()->create();
    $drop = CabCity::factory()->create();

    return array_merge([
        'name' => 'Asha Verma',
        'phone' => '+91 98765 43210',
        'pickup_city_id' => $pickup->id,
        'drop_city_id' => $drop->id,
        'travel_date' => now()->addDays(3)->toDateString(),
        'travel_time' => '09:30',
        'trip_type' => TripType::Outstation->value,
        'message' => 'Need a cab with carrier.',
    ], $overrides);
}

test('a valid booking enquiry is stored with a normalised phone', function () {
    $payload = bookingEnquiryPayload();

    $this->postJson(route('cab.booking.store'), $payload)->assertRedirect();

    $enquiry = BookingEnquiry::query()->first();

    expect(BookingEnquiry::count())->toBe(1)
        ->and($enquiry->name)->toBe('Asha Verma')
        ->and($enquiry->phone)->toBe('9876543210')
        ->and($enquiry->status)->toBe('new')
        ->and($enquiry->pickup_city_id)->toBe($payload['pickup_city_id']);
});

test('missing required fields are rejected and nothing is stored', function () {
    $this->postJson(route('cab.booking.store'), [])
        ->assertStatus(422)
        ->assertJsonValidationErrors([
            'name', 'phone', 'pickup_city_id', 'drop_city_id', 'travel_date', 'travel_time', 'trip_type',
        ]);

    expect(BookingEnquiry::count())->toBe(0);
});

test('a travel date in the past is rejected', function () {
    $payload = bookingEnquiryPayload(['travel_date' => now()->subDay()->toDateString()]);

    $this->postJson(route('cab.booking.store'), $payload)
        ->assertStatus(422)
        ->assertJsonValidationErrors(['travel_date']);

    expect(BookingEnquiry::count())->toBe(0);
});

test('today is accepted as a travel date', function () {
    $payload = bookingEnquiryPayload(['travel_date' => now()->toDateString()]);

    $this->postJson(route('cab.booking.store'), $payload)->assertRedirect();

    expect(BookingEnquiry::count())->toBe(1);
});

test('the sixth request within a minute returns the throttle message as JSON 429', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->postJson(route('cab.booking.store'), bookingEnquiryPayload())->assertRedirect();
    }

    $this->postJson(route('cab.booking.store'), bookingEnquiryPayload())
        ->assertStatus(429)
        ->assertJson([
            'success' => false,
            'message' => 'Too many requests. Please try again in a minute.',
        ]);

    expect(BookingEnquiry::count())->toBe(5);
});

test('submitting a valid enquiry dispatches BookingEnquirySubmitted', function () {
    Event::fake([BookingEnquirySubmitted::class]);

    $this->postJson(route('cab.booking.store'), bookingEnquiryPayload())->assertRedirect();

    Event::assertDispatched(
        BookingEnquirySubmitted::class,
        fn (BookingEnquirySubmitted $event) => $event->data->is(BookingEnquiry::first())
    );
});

test('an invalid submission does not dispatch BookingEnquirySubmitted', function () {
    Event::fake([BookingEnquirySubmitted::class]);

    $this->postJson(route('cab.booking.store'), [])->assertStatus(422);

    Event::assertNotDispatched(BookingEnquirySubmitted::class);
});

test('the listener notifies the admin with BookingEnquirySubmittedNotificationForAdmin', function () {
    Notification::fake();
    $admin = Admin::first() ?? Admin::factory()->create();

    $this->postJson(route('cab.booking.store'), bookingEnquiryPayload())->assertRedirect();

    Notification::assertSentTo($admin, BookingEnquirySubmittedNotificationForAdmin::class);
});
