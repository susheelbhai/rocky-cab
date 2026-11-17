<?php

namespace App\Http\Requests\Webpages;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDpdpConsentRequest extends FormRequest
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
            'is_active' => ['required', 'boolean'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'data_fiduciary_name' => ['required', 'string', 'max:255'],
            'grievance_email' => ['nullable', 'email', 'max:255'],
            'accept_label' => ['required', 'string', 'max:50'],
            'reject_label' => ['required', 'string', 'max:50'],
            'manage_label' => ['required', 'string', 'max:50'],
            'save_label' => ['required', 'string', 'max:50'],
            'privacy_url' => ['nullable', 'string', 'max:255'],
            'cookie_expiry_days' => ['required', 'integer', 'min:1', 'max:730'],
            'purposes' => ['required', 'array', 'min:1'],
            'purposes.*.key' => ['required', 'string', 'max:50', 'alpha_dash', 'distinct'],
            'purposes.*.title' => ['required', 'string', 'max:255'],
            'purposes.*.description' => ['required', 'string'],
            'purposes.*.required' => ['sometimes', Rule::in([true, false, 0, 1, '0', '1'])],
        ];
    }
}
