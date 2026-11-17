<?php

namespace App\Http\Requests\Cab;

use App\Enums\Cab\VehicleCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class VehicleRequest extends FormRequest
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
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('cab_vehicles', 'slug')->ignore($this->route('id'))],
            'category' => ['required', Rule::enum(VehicleCategory::class)],
            'seats' => ['required', 'integer', 'min:1', 'max:255'],
            'luggage_capacity' => ['nullable', 'integer', 'min:0', 'max:255'],
            'has_ac' => ['nullable', 'in:0,1'],
            'rate_per_km' => ['required', 'integer', 'min:0'],
            'features' => ['nullable', 'array'],
            'features.*' => ['string', 'max:255'],
            'inclusions' => ['nullable', 'array'],
            'inclusions.*' => ['string', 'max:255'],
            'exclusions' => ['nullable', 'array'],
            'exclusions.*' => ['string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'in:0,1'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'in:0,1'],
        ];

        if ($this->hasFile('image')) {
            $rules['image'] = 'image|mimes:jpeg,png,webp|max:5120';
        }

        $gallery = $this->file('gallery');
        if (is_array($gallery)) {
            foreach ($gallery as $index => $item) {
                if ($item instanceof UploadedFile) {
                    $rules['gallery.'.$index] = 'image|mimes:jpeg,png,webp|max:5120';
                }
            }
        }

        return $rules;
    }
}
