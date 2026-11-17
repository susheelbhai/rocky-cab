<?php

namespace App\Http\Requests\Webpages;

use App\Support\Recaptcha;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class UserQueryRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ];

        if (Recaptcha::isActive()) {
            $rules[Recaptcha::FIELD] = 'required|string';
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            Recaptcha::FIELD.'.required' => 'Please complete the captcha verification.',
        ];
    }

    protected function withValidator(Validator $validator): void
    {
        if (! Recaptcha::isActive()) {
            return;
        }

        $validator->after(function (Validator $validator): void {
            // Tokens are single-use: only spend one with Google once every other field passes.
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            if (! Recaptcha::verify((string) $this->input(Recaptcha::FIELD), $this->ip())) {
                $validator->errors()->add(Recaptcha::FIELD, 'Captcha verification failed. Please try again.');
            }
        });
    }
}
