<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGeneralSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Update this as needed for authorization logic
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $phoneRegex = 'regex:/^\+?[0-9][0-9 \-]{7,14}$/';

        $rules = [
            'app_name' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'address' => 'nullable|string|max:500',
            'phone' => ['nullable', 'string', $phoneRegex],
            'phone2' => ['nullable', 'string', $phoneRegex],
            'email' => 'nullable|email|max:255',
            'facebook' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
            'whatsapp' => ['nullable', 'string', $phoneRegex],
            'working_hours' => 'nullable|string|max:255',
        ];

        if ($this->hasFile('square_dark_logo')) {
            $rules['square_dark_logo'] = 'file|mimes:png,svg,jpeg,jpg,webp|mimetypes:image/png,image/svg+xml,image/jpeg,image/webp|max:2048';
        }
        if ($this->hasFile('dark_logo')) {
            $rules['dark_logo'] = 'file|mimes:png,svg,jpeg,jpg,webp|mimetypes:image/png,image/svg+xml,image/jpeg,image/webp|max:2048';
        }
        if ($this->hasFile('square_light_logo')) {
            $rules['square_light_logo'] = 'file|mimes:png,svg,jpeg,jpg,webp|mimetypes:image/png,image/svg+xml,image/jpeg,image/webp|max:2048';
        }
        if ($this->hasFile('light_logo')) {
            $rules['light_logo'] = 'file|mimes:png,svg,jpeg,jpg,webp|mimetypes:image/png,image/svg+xml,image/jpeg,image/webp|max:2048';
        }

        return $rules;
    }
}
