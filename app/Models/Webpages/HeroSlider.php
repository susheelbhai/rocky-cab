<?php

namespace App\Models\Webpages;

use App\Models\BaseModels\BaseExternalMediaModel;
use App\Traits\HasDynamicMediaAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HeroSlider extends BaseExternalMediaModel
{
    use HasDynamicMediaAttributes, HasFactory;

    protected $table = 'hero_sliders';

    protected $fillable = [
        'badge_text',
        'heading',
        'description',
        'heading_color',
        'description_color',
        'badge_color',
        'badge_bg_color',
        'button1_text',
        'button1_url',
        'button1_style',
        'button1_target',
        'button2_text',
        'button2_url',
        'button2_style',
        'button2_target',
        'text_position_x',
        'text_position_y',
        'text_width',
        'text_offset_x',
        'text_offset_y',
        'text_alignment',
        'buttons_position',
        'buttons_offset_x',
        'buttons_offset_y',
        'foreground_position_x',
        'foreground_position_y',
        'foreground_width',
        'foreground_offset_x',
        'foreground_offset_y',
        'overlay_color',
        'overlay_opacity',
        'features_json',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'features_json' => 'array',
        'overlay_opacity' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    protected array $mediaAttributes = [
        'background_image',
        'foreground_image',
    ];

    public function registerMediaCollections(): void
    {
        foreach ($this->mediaAttributes as $attribute) {
            $this->addMediaCollection($attribute)->singleFile();
        }
    }
}
