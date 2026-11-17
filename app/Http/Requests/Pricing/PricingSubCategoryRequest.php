<?php

namespace App\Http\Requests\Pricing;

use Illuminate\Foundation\Http\FormRequest;

class PricingSubCategoryRequest extends FormRequest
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
            'pricing_category_id' => 'required|integer|exists:pricing_categories,id',
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'is_default' => 'required|in:0,1',
            'sort_order' => 'nullable|integer',
            'is_active' => 'required|in:0,1',
        ];
    }
}
