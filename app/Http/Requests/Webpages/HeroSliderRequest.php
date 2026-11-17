<?php

namespace App\Http\Requests\Webpages;

use Illuminate\Foundation\Http\FormRequest;

class HeroSliderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'badge_text' => 'nullable|string|max:255',
            'heading' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'heading_color' => 'nullable|string|max:50',
            'description_color' => 'nullable|string|max:50',
            'badge_color' => 'nullable|string|max:50',
            'badge_bg_color' => 'nullable|string|max:50',
            'button1_text' => 'nullable|string|max:255',
            'button1_url' => 'nullable|string|max:500',
            'button1_style' => 'nullable|in:filled,outline',
            'button1_target' => 'nullable|in:_self,_blank',
            'button2_text' => 'nullable|string|max:255',
            'button2_url' => 'nullable|string|max:500',
            'button2_style' => 'nullable|in:filled,outline',
            'button2_target' => 'nullable|in:_self,_blank',
            'text_position_x' => 'nullable|in:left,center,right',
            'text_position_y' => 'nullable|in:top,center,bottom',
            'text_width' => 'nullable|string|max:10',
            'text_offset_x' => 'nullable|string|max:50',
            'text_offset_y' => 'nullable|string|max:50',
            'text_alignment' => 'nullable|in:left,center,right',
            'buttons_position' => 'nullable|in:below_text,custom',
            'buttons_offset_x' => 'nullable|string|max:50',
            'buttons_offset_y' => 'nullable|string|max:50',
            'foreground_position_x' => 'nullable|in:left,center,right',
            'foreground_position_y' => 'nullable|in:top,center,bottom',
            'foreground_width' => 'nullable|string|max:10',
            'foreground_offset_x' => 'nullable|string|max:50',
            'foreground_offset_y' => 'nullable|string|max:50',
            'overlay_color' => 'nullable|string|max:50',
            'overlay_opacity' => 'nullable|integer|min:0|max:100',
            'features' => 'nullable|array',
            'features.*' => 'nullable',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|in:0,1',
        ];

        if ($this->hasFile('background_image')) {
            $rules['background_image'] = 'image|mimes:jpeg,png,jpg,webp|max:5120';
        }

        if ($this->hasFile('foreground_image')) {
            $rules['foreground_image'] = 'image|mimes:jpeg,png,jpg,webp|max:5120';
        }

        return $rules;
    }
}
