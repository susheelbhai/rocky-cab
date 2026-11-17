<?php

namespace App\Http\Requests\Cab;

use Illuminate\Foundation\Http\FormRequest;

class FareEstimateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'fares' => ['required', 'array'],
            'fares.*.vehicle_id' => ['required', 'integer', 'distinct', 'exists:cab_vehicles,id'],
            'fares.*.amount' => ['required', 'integer', 'min:0'],
        ];
    }
}
