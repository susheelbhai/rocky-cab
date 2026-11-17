<?php

namespace App\Http\Requests\Common;

use Illuminate\Foundation\Http\FormRequest;

class PartnerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('partner') ?? $this->route('id');
        $uniquePhone = 'unique:partners,phone';
        $uniqueEmail = 'unique:partners,email';
        if ($id) {
            $uniquePhone .= ",{$id}";
            $uniqueEmail .= ",{$id}";
        }
        $rules = [
            'name' => 'required',
            'phone' => ['required', $uniquePhone],
            'email' => ['required', 'email', $uniqueEmail],
        ];
        if ($this->hasFile('profile_pic')) {
            $rules['profile_pic'] = 'file|mimes:jpeg,png,jpg,gif,svg,webp|mimetypes:image/jpeg,image/png,image/gif,image/svg+xml,image/webp|max:2048';
        }

        return $rules;
    }
}
