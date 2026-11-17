<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Models\Auth\Admin;
use App\Models\Cab\BookingEnquiry;
use App\Models\Cab\CabCity;

/**
 * Feature: rocky-cab-website, Property 10: Enquiry list order
 *
 * **Validates: Requirements 8.2**
 */
test('admin enquiry list is ordered by id descending regardless of created_at, across pages', function () {
    mt_srand(20260610);

    $admin = Admin::factory()->create();
    $pickup = CabCity::factory()->create(['slug' => 'order-pickup']);
    $drop = CabCity::factory()->create(['slug' => 'order-drop']);

    for ($iteration = 0; $iteration < 12; $iteration++) {
        BookingEnquiry::query()->delete();

        $count = mt_rand(1, 40);
        $ids = [];
        for ($i = 0; $i < $count; $i++) {
            $enquiry = BookingEnquiry::factory()->create([
                'pickup_city_id' => $pickup->id,
                'drop_city_id' => $drop->id,
            ]);
            // Random timestamps unrelated to insert order prove created_at is not the sort key.
            $stamp = now()->subSeconds(mt_rand(0, 5_000_000))->toDateTimeString();
            BookingEnquiry::query()->whereKey($enquiry->id)->update(['created_at' => $stamp, 'updated_at' => $stamp]);
            $ids[] = $enquiry->id;
        }

        rsort($ids);

        $actual = [];
        $page = 1;
        do {
            // Inertia XHR request: returns the page object as JSON without needing the compiled page asset.
            $response = $this->actingAs($admin, 'admin')
                ->getJson(route('admin.cab.enquiries.index', ['page' => $page]), [
                    'X-Inertia' => 'true',
                    'X-Inertia-Version' => (string) app(HandleInertiaRequests::class)->version(request()),
                ])
                ->assertOk();

            $paginator = $response->json('props.data');
            expect($paginator)->toBeArray();

            foreach ($paginator['data'] as $row) {
                $actual[] = $row['id'];
            }

            $lastPage = $paginator['last_page'];
            $page++;
        } while ($page <= $lastPage);

        expect($actual)->toBe($ids);
    }
});
