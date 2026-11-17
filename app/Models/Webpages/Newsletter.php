<?php

namespace App\Models\Webpages;

use App\Models\Model;
use Database\Factories\Webpages\NewsletterFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Newsletter extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return NewsletterFactory::new();
    }

    protected $guarded = [];
}
