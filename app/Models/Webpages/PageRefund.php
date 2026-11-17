<?php

namespace App\Models\Webpages;

use App\Models\Model;
use Carbon\Carbon;
use Database\Factories\Webpages\PageRefundFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PageRefund extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return PageRefundFactory::new();
    }

    protected $table = 'page_refund';

    // Override the default accessor for updated_at
    public function getUpdatedAtAttribute($value): string
    {
        return Carbon::parse($value)->format('jS F Y');
    }
}
