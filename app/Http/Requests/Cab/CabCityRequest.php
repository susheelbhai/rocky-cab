<?php

namespace App\Http\Requests\Cab;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CabCityRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('cab_cities', 'slug')->ignore($this->route('id'))],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'in:0,1'],
        ];
    }
}
