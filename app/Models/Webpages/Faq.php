<?php

namespace App\Models\Webpages;

use App\Models\Model;
use Database\Factories\Webpages\FaqFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Faq extends Model
{
    /** @use HasFactory<FaqFactory> */
    use HasFactory;

    protected static function newFactory()
    {
        return FaqFactory::new();
    }

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(FaqCategory::class, 'faq_category_id');
    }
}
