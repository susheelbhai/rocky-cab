<?php

namespace App\Http\Requests\Dashboard;

use App\Support\TwoFactorAuth;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ConfirmTwoFactorCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $role = (string) $this->route('two_factor_role', 'user');

        return TwoFactorAuth::enabledFor($role);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string'],
        ];
    }
}
