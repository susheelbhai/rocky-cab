<?php

use App\Exports\Cab\Admin\BookingEnquiriesExport;
use App\Http\Middleware\HandleInertiaRequests;
use App\Models\Auth\Admin;
use App\Models\Cab\BookingEnquiry;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

beforeEach(function () {
    $this->admin = Admin::first() ?? Admin::factory()->create();
});

function cabEnquiryInertiaGet(string $uri): Illuminate\Testing\TestResponse
{
    $version = app(HandleInertiaRequests::class)->version(Request::create('/'));

    return test()->actingAs(test()->admin, 'admin')->get($uri, array_filter([
        'X-Inertia' => 'true',
        'X-Inertia-Version' => $version,
    ]));
}

test('enquiry index and show return data', function () {
    $enquiry = BookingEnquiry::factory()->create();

    cabEnquiryInertiaGet(route('admin.cab.enquiries.index'))->assertOk()->assertJsonPath('component', 'cab/admin/enquiries/index');
    cabEnquiryInertiaGet(route('admin.cab.enquiries.show', $enquiry->id))
        ->assertOk()
        ->assertJsonPath('props.data.id', $enquiry->id)
        ->assertJsonPath('props.data.phone', $enquiry->phone);
});

test('enquiry index filters by status', function () {
    BookingEnquiry::factory()->create(['status' => 'new']);
    $confirmed = BookingEnquiry::factory()->create(['status' => 'confirmed']);

    $response = cabEnquiryInertiaGet(route('admin.cab.enquiries.index', ['status' => 'confirmed']))->assertOk();

    expect(collect($response->json('props.data.data'))->pluck('id')->all())->toBe([$confirmed->id]);
});

test('admin can change an enquiry status', function () {
    $enquiry = BookingEnquiry::factory()->create(['status' => 'new']);

    $this->actingAs($this->admin, 'admin')
        ->patch(route('admin.cab.enquiries.status', $enquiry->id), ['status' => 'confirmed'])
        ->assertRedirect();

    expect($enquiry->fresh()->status)->toBe('confirmed');
});

test('invalid enquiry status is rejected', function () {
    $enquiry = BookingEnquiry::factory()->create(['status' => 'new']);

    $this->actingAs($this->admin, 'admin')
        ->patchJson(route('admin.cab.enquiries.status', $enquiry->id), ['status' => 'bogus'])
        ->assertStatus(422)->assertJsonValidationErrors(['status']);

    $this->actingAs($this->admin, 'admin')
        ->patchJson(route('admin.cab.enquiries.status', $enquiry->id), [])
        ->assertStatus(422)->assertJsonValidationErrors(['status']);

    expect($enquiry->fresh()->status)->toBe('new');
});

test('admin can delete an enquiry', function () {
    $enquiry = BookingEnquiry::factory()->create();

    $this->actingAs($this->admin, 'admin')
        ->delete(route('admin.cab.enquiries.destroy', $enquiry->id))
        ->assertRedirect(route('admin.cab.enquiries.index'));

    expect(BookingEnquiry::find($enquiry->id))->toBeNull();
});

test('export is a GET xlsx download', function () {
    BookingEnquiry::factory()->create();

    $response = $this->actingAs($this->admin, 'admin')->get(route('admin.cab.enquiries.export'));

    $response->assertOk()->assertDownload();
    expect($response->headers->get('content-disposition'))->toContain('booking-enquiries-')->toContain('.xlsx');
});

test('export filters by date range', function () {
    $old = BookingEnquiry::factory()->create();
    $old->forceFill(['created_at' => '2026-01-10 10:00:00'])->saveQuietly();
    $mid = BookingEnquiry::factory()->create();
    $mid->forceFill(['created_at' => '2026-02-10 10:00:00'])->saveQuietly();
    $new = BookingEnquiry::factory()->create();
    $new->forceFill(['created_at' => '2026-03-10 10:00:00'])->saveQuietly();

    Excel::fake();

    $exportedIds = function (array $query): array {
        Excel::fake();
        test()->actingAs(test()->admin, 'admin')->get(route('admin.cab.enquiries.export', $query))->assertOk();
        $ids = [];
        Excel::assertDownloaded(
            'booking-enquiries-'.now()->format('Y-m-d').'.xlsx',
            function (BookingEnquiriesExport $export) use (&$ids) {
                foreach ($export->generator() as $row) {
                    $ids[] = $row->id;
                }

                return true;
            },
        );

        return $ids;
    };

    expect($exportedIds([]))->toBe([$old->id, $mid->id, $new->id])
        ->and($exportedIds(['date_from' => '2026-02-01']))->toBe([$mid->id, $new->id])
        ->and($exportedIds(['date_to' => '2026-02-28']))->toBe([$old->id, $mid->id])
        ->and($exportedIds(['date_from' => '2026-02-01', 'date_to' => '2026-02-28']))->toBe([$mid->id]);
});

test('export rejects malformed dates', function () {
    $this->actingAs($this->admin, 'admin')
        ->getJson(route('admin.cab.enquiries.export', ['date_from' => '10/02/2026']))
        ->assertStatus(422)->assertJsonValidationErrors(['date_from']);
});
