<?php

namespace App\Http\Requests\Webpages;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get custom error messages with human-readable image positions.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $messages = [];

        $ordinals = ['1st', '2nd', '3rd', '4th', '5th', '6th', '7th', '8th', '9th', '10th'];

        if ($this->hasFile('images')) {
            foreach (array_keys($this->file('images')) as $key) {
                $label = isset($ordinals[$key]) ? $ordinals[$key] : ($key + 1).'th';
                $messages["images.{$key}.mimes"] = "The {$label} image must be a jpeg, png, jpg, gif, svg, or webp file.";
                $messages["images.{$key}.max"] = "The {$label} image must not exceed 2MB.";
            }
        }

        return $messages;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $imageRules = $this->isMethod('POST')
            ? ['required', 'array', 'min:1']
            : ['nullable', 'array'];

        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'images' => $imageRules,
        ];

        // Only validate items that are actual file uploads (not existing URL strings)
        if ($this->hasFile('images')) {
            foreach ($this->file('images') as $key => $file) {
                $rules["images.{$key}"] = 'mimes:jpeg,png,jpg,gif,svg,webp|max:2048';
            }
        }

        return $rules;
    }
}
