<?php

namespace App\Traits;

use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

trait HasMediaConversions
{
    protected function addDefaultMediaConversions(): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Max, 150, 150)
            ->sharpen(10)
            ->keepOriginalImageFormat();

        $this->addMediaConversion('thumbSquare')
            ->fit(Fit::Crop, 150, 150)
            ->sharpen(10)
            ->keepOriginalImageFormat();

        // Maintain aspect ratio for other sizes
        $this->addMediaConversion('small')
            ->width(320)
            ->sharpen(5)
            ->keepOriginalImageFormat();

        $this->addMediaConversion('medium_small')
            ->width(480)
            ->sharpen(5)
            ->keepOriginalImageFormat();

        $this->addMediaConversion('medium')
            ->width(640)
            ->sharpen(5)
            ->keepOriginalImageFormat();

        $this->addMediaConversion('medium_large')
            ->width(800)
            ->sharpen(4)
            ->keepOriginalImageFormat();

        $this->addMediaConversion('large')
            ->width(1024)
            ->sharpen(3)
            ->keepOriginalImageFormat();

        $this->addMediaConversion('xlarge')
            ->width(1920)
            ->sharpen(2)
            ->keepOriginalImageFormat();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        // SVGs are vector files — skip all conversions and serve the original directly
        if ($media?->mime_type === 'image/svg+xml') {
            return;
        }

        $this->addDefaultMediaConversions();
    }
}
