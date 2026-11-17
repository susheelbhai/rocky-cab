<?php

namespace App\Http\Requests\Cab;

use App\Enums\Cab\TripType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('phone'))) {
            $this->merge(['phone' => str_replace([' ', '-'], '', $this->input('phone'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^(\+91)?[6-9][0-9]{9}$/'],
            'pickup_city_id' => ['required', 'integer', 'exists:cab_cities,id'],
            'drop_city_id' => ['required', 'integer', 'different:pickup_city_id', 'exists:cab_cities,id'],
            'travel_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'travel_time' => ['required', 'date_format:H:i'],
            'trip_type' => ['required', Rule::enum(TripType::class)],
            'vehicle_id' => ['nullable', 'integer', 'exists:cab_vehicles,id'],
            'cab_route_id' => ['nullable', 'integer', 'exists:cab_routes,id'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
