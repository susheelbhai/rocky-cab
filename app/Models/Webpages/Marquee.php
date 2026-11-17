<?php

namespace App\Models\Webpages;

use App\Models\Model;
use Database\Factories\Webpages\MarqueeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Marquee extends Model
{
    /** @use HasFactory<MarqueeFactory> */
    use HasFactory;

    protected static function newFactory()
    {
        return MarqueeFactory::new();
    }

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
