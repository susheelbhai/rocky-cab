<?php

namespace App\Models\Webpages;

use App\Models\Model;
use Carbon\Carbon;
use Database\Factories\Webpages\PageTncFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PageTnc extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return PageTncFactory::new();
    }

    protected $table = 'page_tnc';

    public function getUpdatedAtAttribute($value): string
    {
        return Carbon::parse($value)->format('jS F Y');
    }
}
