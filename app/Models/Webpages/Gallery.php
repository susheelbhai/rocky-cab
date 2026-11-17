<?php

namespace App\Models\Webpages;

use App\Models\BaseModels\BaseInternalMediaModel;
use App\Traits\HasDynamicMediaAttributes;
use Database\Factories\Webpages\GalleryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gallery extends BaseInternalMediaModel
{
    use HasDynamicMediaAttributes, HasFactory;

    protected static function newFactory()
    {
        return GalleryFactory::new();
    }

    protected $mediaAttributes = [
        'images',
    ];

    public function registerMediaCollections(): void
    {
        foreach ($this->mediaAttributes as $attribute) {
            $this->addMediaCollection($attribute);
        }
    }
}
