<?php

namespace App\Models\Webpages;

use App\Models\BaseModels\BaseExternalMediaModel;
use App\Traits\HasDynamicMediaAttributes;
use Database\Factories\Webpages\PortfolioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Portfolio extends BaseExternalMediaModel
{
    use HasDynamicMediaAttributes, HasFactory;

    protected static function newFactory()
    {
        return PortfolioFactory::new();
    }

    protected $table = 'clients';

    protected array $mediaAttributes = ['logo'];

    public function registerMediaCollections(): void
    {
        foreach ($this->mediaAttributes as $attribute) {
            $this->addMediaCollection($attribute)->singleFile();
        }
    }
}
