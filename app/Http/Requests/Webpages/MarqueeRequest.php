<?php

namespace App\Http\Requests\Webpages;

use Illuminate\Foundation\Http\FormRequest;

class MarqueeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'text' => 'required|string|max:255',
            'url' => 'nullable|url|max:255',
            'target' => 'required|in:_self,_blank',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'required|in:0,1',
        ];
    }
}
