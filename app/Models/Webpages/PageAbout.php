<?php

namespace App\Models\Webpages;

use App\Models\BaseModels\BaseExternalMediaModel;
use App\Traits\HasDynamicMediaAttributes;
use Database\Factories\Webpages\PageAboutFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PageAbout extends BaseExternalMediaModel
{
    use HasDynamicMediaAttributes, HasFactory;

    protected static function newFactory()
    {
        return PageAboutFactory::new();
    }

    protected $table = 'page_about';

    protected array $mediaAttributes = [
        'banner',
        'founder_image',
    ];

    public function registerMediaCollections(): void
    {
        foreach ($this->mediaAttributes as $attribute) {
            $this->addMediaCollection($attribute)->singleFile();
        }
    }
}
