<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        $length = (int) config('otp.length', 6);

        return [
            'identifier' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'digits:'.$length],
            'remember' => ['sometimes', 'boolean'],
        ];
    }
}
