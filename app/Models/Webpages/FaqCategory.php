<?php

namespace App\Models\Webpages;

use App\Models\Model;
use Database\Factories\Webpages\FaqCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FaqCategory extends Model
{
    /** @use HasFactory<FaqCategoryFactory> */
    use HasFactory;

    protected static function newFactory()
    {
        return FaqCategoryFactory::new();
    }
}
