<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Auth\Admin;
use App\Models\Auth\Partner;
use App\Models\Auth\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->phone === '') {
            $this->merge(['phone' => null]);
        }

        if (! $this->hasFile('profile_pic')) {
            $data = $this->all();
            unset($data['profile_pic']);
            $this->replace($data);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        [$modelClass, $user] = $this->resolveModel();
        $id = $user?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique($modelClass)->ignore($id),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:32',
                Rule::unique((new $modelClass)->getTable(), 'phone')->ignore($id),
            ],
            'profile_pic' => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,svg,webp', 'mimetypes:image/jpeg,image/png,image/gif,image/svg+xml,image/webp', 'max:5120'],
        ];
    }

    /**
     * Resolve the model class + authenticated user for the active guard so the
     * uniqueness rules target the correct table (users / admins / partners).
     *
     * @return array{0: class-string, 1: object|null}
     */
    private function resolveModel(): array
    {
        foreach (['admin' => Admin::class, 'partner' => Partner::class] as $guard => $class) {
            $user = $this->user($guard);

            if ($user !== null) {
                return [$class, $user];
            }
        }

        return [User::class, $this->user()];
    }
}
