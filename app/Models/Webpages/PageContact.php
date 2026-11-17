<?php

namespace App\Models\Webpages;

use App\Models\BaseModels\BaseExternalMediaModel;
use App\Traits\HasDynamicMediaAttributes;
use Database\Factories\Webpages\PageContactFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PageContact extends BaseExternalMediaModel
{
    use HasDynamicMediaAttributes, HasFactory;

    protected $guarded = [];

    protected static function newFactory()
    {
        return PageContactFactory::new();
    }

    protected $table = 'page_contact';

    protected array $mediaAttributes = [];

    public function registerMediaCollections(): void
    {
        foreach ($this->mediaAttributes as $attribute) {
            $this->addMediaCollection($attribute)->singleFile();
        }
    }
}
