<?php

namespace Database\Factories\Webpages;

use App\Models\Webpages\HeroSlider;
use Illuminate\Database\Eloquent\Factories\Factory;

class HeroSliderFactory extends Factory
{
    protected $model = HeroSlider::class;

    public function definition(): array
    {
        return [
            'badge_text' => $this->faker->optional()->words(3, true),
            'heading' => $this->faker->sentence(5),
            'description' => $this->faker->optional()->sentence(10),
            'heading_color' => '#1e293b',
            'description_color' => '#475569',
            'badge_color' => '#1e40af',
            'badge_bg_color' => '#eff6ff',
            'button1_text' => $this->faker->optional()->word(),
            'button1_url' => $this->faker->optional()->url(),
            'button1_style' => 'filled',
            'button1_target' => '_self',
            'button2_text' => $this->faker->optional()->word(),
            'button2_url' => $this->faker->optional()->url(),
            'button2_style' => 'outline',
            'button2_target' => '_self',
            'text_position_x' => 'left',
            'text_position_y' => 'center',
            'text_width' => '50',
            'text_offset_x' => null,
            'text_offset_y' => null,
            'text_alignment' => 'left',
            'buttons_position' => 'below_text',
            'buttons_offset_x' => null,
            'buttons_offset_y' => null,
            'foreground_position_x' => 'right',
            'foreground_position_y' => 'center',
            'foreground_width' => '40',
            'foreground_offset_x' => null,
            'foreground_offset_y' => null,
            'overlay_color' => null,
            'overlay_opacity' => 0,
            'features_json' => null,
            'sort_order' => $this->faker->numberBetween(0, 10),
            'is_active' => 1,
        ];
    }
}
