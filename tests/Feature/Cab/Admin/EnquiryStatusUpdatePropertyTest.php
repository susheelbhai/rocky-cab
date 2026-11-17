<?php

use App\Models\Auth\Admin;
use App\Models\Cab\BookingEnquiry;

/**
 * Feature: rocky-cab-website, Property 11: Status update accepts only defined statuses
 *
 * **Validates: Requirements 8.4**
 */
const ENQUIRY_VALID_STATUSES = ['new', 'contacted', 'confirmed', 'completed', 'cancelled'];

test('status update accepts exactly the five defined statuses', function () {
    mt_srand(20260611);
    $admin = Admin::first() ?? Admin::factory()->create();
    $enquiry = BookingEnquiry::factory()->create();

    for ($iteration = 0; $iteration < 50; $iteration++) {
        $status = ENQUIRY_VALID_STATUSES[mt_rand(0, 4)];

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.cab.enquiries.status', $enquiry->id), ['status' => $status])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        expect($enquiry->fresh()->status)->toBe($status);
    }
});

test('status update rejects any other string and leaves status unchanged', function () {
    mt_srand(20260612);
    $admin = Admin::first() ?? Admin::factory()->create();
    $enquiry = BookingEnquiry::factory()->create(['status' => 'contacted']);
    $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789_-!@#$ ';

    for ($iteration = 0; $iteration < 100; $iteration++) {
        $length = mt_rand(1, 14);
        $candidate = '';
        for ($i = 0; $i < $length; $i++) {
            $candidate .= $alphabet[mt_rand(0, strlen($alphabet) - 1)];
        }

        // Mutations of valid values (case change, suffix) are also invalid.
        if ($iteration % 4 === 0) {
            $candidate = strtoupper(ENQUIRY_VALID_STATUSES[mt_rand(0, 4)]);
        } elseif ($iteration % 4 === 1) {
            $candidate = ENQUIRY_VALID_STATUSES[mt_rand(0, 4)].'x';
        }

        // The TrimStrings middleware would turn padded valid values into valid ones.
        if (in_array(trim($candidate), ENQUIRY_VALID_STATUSES, true)) {
            continue;
        }

        $this->actingAs($admin, 'admin')
            ->patchJson(route('admin.cab.enquiries.status', $enquiry->id), ['status' => $candidate])
            ->assertStatus(422);

        expect($enquiry->fresh()->status)->toBe('contacted');
    }
});
