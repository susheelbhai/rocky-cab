<?php

namespace App\Http\Requests\Pricing;

use Illuminate\Foundation\Http\FormRequest;

class PricingPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize features to an array. The TSX `tags` input submits an array,
     * while the Blade `tags` input submits a comma-separated string.
     */
    protected function prepareForValidation(): void
    {
        $features = $this->input('features');

        if (is_string($features)) {
            $features = array_values(array_filter(array_map('trim', explode(',', $features))));
            $this->merge(['features' => $features]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'pricing_sub_category_id' => 'required|integer|exists:pricing_sub_categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'old_price' => 'nullable|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'price_suffix' => 'nullable|string|max:50',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'is_popular' => 'required|in:0,1',
            'button_text' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
            'is_active' => 'required|in:0,1',
        ];
    }
}
