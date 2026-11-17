<?php

namespace App\Http\Controllers\Cab\User;

use App\Events\Cab\BookingEnquirySubmitted;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cab\BookingEnquiryRequest;
use App\Models\Cab\BookingEnquiry;
use App\Services\Cab\PhoneNormalizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class BookingEnquiryController extends Controller
{
    public function store(BookingEnquiryRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();
        $validated['phone'] = PhoneNormalizer::normalize($validated['phone']);

        $enquiry = new BookingEnquiry;
        $enquiry->fill($validated);
        $enquiry->status = 'new';
        $enquiry->save();

        event(new BookingEnquirySubmitted($enquiry));

        return $this->respond('back', 'Thank you! We will contact you shortly.');
    }
}
