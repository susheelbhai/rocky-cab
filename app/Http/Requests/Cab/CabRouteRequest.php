<?php

namespace App\Http\Requests\Cab;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CabRouteRequest extends FormRequest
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
        $id = $this->route('id');

        return [
            'pickup_city_id' => ['required', 'integer', 'exists:cab_cities,id'],
            'drop_city_id' => [
                'required', 'integer', 'different:pickup_city_id', 'exists:cab_cities,id',
                Rule::unique('cab_routes', 'drop_city_id')
                    ->where('pickup_city_id', $this->input('pickup_city_id'))
                    ->ignore($id),
            ],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('cab_routes', 'slug')->ignore($id)],
            'distance_km' => ['required', 'integer', 'min:1', 'max:65535'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:65535'],
            'starting_fare' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
            'travel_tips' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'in:0,1'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'in:0,1'],
        ];
    }
}
