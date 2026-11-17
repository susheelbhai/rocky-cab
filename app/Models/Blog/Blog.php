<?php

namespace App\Models\Blog;

use App\Models\BaseModels\BaseExternalMediaModel;
use App\Traits\HasDynamicMediaAttributes;
use Database\Factories\Blog\BlogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends BaseExternalMediaModel
{
    use HasDynamicMediaAttributes, HasFactory, SoftDeletes;

    protected $casts = [
        'sort_order' => 'integer',
    ];

    protected static function newFactory()
    {
        return BlogFactory::new();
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
