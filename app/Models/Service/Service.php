<?php

namespace App\Models\Service;

use App\Models\BaseModels\BaseExternalMediaModel;
use App\Traits\HasDynamicMediaAttributes;
use Database\Factories\Service\ServiceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends BaseExternalMediaModel
{
    use HasDynamicMediaAttributes, HasFactory;

    protected $casts = [
        'sort_order' => 'integer',
    ];

    protected static function newFactory()
    {
        return ServiceFactory::new();
    }

    protected $mediaAttributes = [
        'display_img',
        'ad_img',
    ];

    public function registerMediaCollections(): void
    {
        foreach ($this->mediaAttributes as $attribute) {
            $this->addMediaCollection($attribute)->singleFile();
        }
    }
}
