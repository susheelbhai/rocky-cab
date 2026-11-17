<?php

namespace App\Http\Controllers\Cab\Admin;

use App\Enums\Cab\EnquiryStatus;
use App\Exports\Cab\Admin\BookingEnquiriesExport;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cab\EnquiryStatusRequest;
use App\Models\Cab\BookingEnquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;

class BookingEnquiryController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');

        $data = BookingEnquiry::query()
            ->with(['pickupCity:id,name', 'dropCity:id,name'])
            ->when($status && EnquiryStatus::tryFrom((string) $status), fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (BookingEnquiry $enquiry): array => [
                'id' => $enquiry->id,
                'name' => $enquiry->name,
                'phone' => $enquiry->phone,
                'pickup_city' => $enquiry->pickupCity?->name,
                'drop_city' => $enquiry->dropCity?->name,
                'trip_type_label' => $enquiry->trip_type_label,
                'travel_date' => Helper::customDate($enquiry->travel_date),
                'travel_time' => $enquiry->travel_time,
                'status' => $enquiry->status,
                'status_label' => $enquiry->status_label,
                'created_date_time' => $enquiry->created_date_time,
            ]);

        $this->seo(title: 'Booking Enquiries — Admin');
        $this->breadcrumbs([['title' => 'Booking Enquiries']]);

        return $this->render('cab/admin/enquiries/index', [
            'data' => $data,
            'filters' => ['status' => $status],
            'statusOptions' => EnquiryStatus::options(),
        ]);
    }

    public function show($id)
    {
        $enquiry = BookingEnquiry::with(['pickupCity:id,name', 'dropCity:id,name', 'route', 'vehicle:id,name'])->findOrFail($id);

        $data = [
            'id' => $enquiry->id,
            'name' => $enquiry->name,
            'phone' => $enquiry->phone,
            'pickup_city' => $enquiry->pickupCity?->name,
            'drop_city' => $enquiry->dropCity?->name,
            'route' => $enquiry->route?->title,
            'vehicle' => $enquiry->vehicle?->name,
            'trip_type_label' => $enquiry->trip_type_label,
            'travel_date' => Helper::customDate($enquiry->travel_date),
            'travel_time' => $enquiry->travel_time,
            'message' => $enquiry->message,
            'status' => $enquiry->status,
            'status_label' => $enquiry->status_label,
            'created_date_time' => $enquiry->created_date_time,
        ];

        $this->seo(title: "Enquiry #{$enquiry->id} — Admin");
        $this->breadcrumbs([['title' => 'Booking Enquiries', 'href' => route('admin.cab.enquiries.index')], ['title' => 'Detail']]);

        return $this->render('cab/admin/enquiries/show', [
            'data' => $data,
            'statusOptions' => EnquiryStatus::options(),
        ]);
    }

    public function status(EnquiryStatusRequest $request, $id): RedirectResponse|JsonResponse
    {
        $enquiry = BookingEnquiry::findOrFail($id);
        $enquiry->status = $request->status;
        $enquiry->save();

        return $this->respond('back', 'Status updated successfully');
    }

    public function destroy($id): RedirectResponse|JsonResponse
    {
        BookingEnquiry::findOrFail($id)->delete();

        return $this->respond('admin.cab.enquiries.index', 'Enquiry deleted successfully');
    }

    public function export(Request $request)
    {
        $request->validate([
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d',
        ]);

        $query = BookingEnquiry::query()->with(['pickupCity:id,name', 'dropCity:id,name', 'vehicle:id,name'])->orderBy('id');

        if ($request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $date = now()->format('Y-m-d');

        return Excel::download(
            new BookingEnquiriesExport($this->toGenerator($query->cursor())),
            "booking-enquiries-{$date}.xlsx",
            ExcelWriter::XLSX,
        );
    }

    private function toGenerator(iterable $iterable): \Generator
    {
        foreach ($iterable as $item) {
            yield $item;
        }
    }
}
