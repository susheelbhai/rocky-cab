<?php

namespace App\Models\Webpages;

use App\Models\Model;
use Carbon\Carbon;
use Database\Factories\Webpages\PagePrivacyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PagePrivacy extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return PagePrivacyFactory::new();
    }

    protected $table = 'page_privacy';

    public function getUpdatedAtAttribute($value): string
    {
        return Carbon::parse($value)->format('jS F Y');
    }
}
