<?php

namespace App\Http\Requests\Webpages;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required',
            'message' => 'required',
        ];
    }
}
