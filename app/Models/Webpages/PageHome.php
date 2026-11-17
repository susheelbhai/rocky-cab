<?php

namespace App\Models\Webpages;

use App\Models\BaseModels\BaseInternalMediaModel;
use App\Traits\HasDynamicMediaAttributes;
use Database\Factories\Webpages\PageHomeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PageHome extends BaseInternalMediaModel
{
    use HasDynamicMediaAttributes, HasFactory;

    protected static function newFactory()
    {
        return PageHomeFactory::new();
    }

    protected $table = 'page_home';

    protected array $mediaAttributes = [
        'banner_image',
        'about_image',
        'why_us_image',
    ];

    public function registerMediaCollections(): void
    {
        foreach ($this->mediaAttributes as $attribute) {
            $this->addMediaCollection($attribute)->singleFile();
        }
    }
}
