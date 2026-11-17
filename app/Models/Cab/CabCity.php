<?php

namespace App\Models\Cab;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CabCity extends Model
{
    use HasFactory;

    protected $table = 'cab_cities';

    protected $guarded = [];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function pickupRoutes(): HasMany
    {
        return $this->hasMany(CabRoute::class, 'pickup_city_id');
    }

    public function dropRoutes(): HasMany
    {
        return $this->hasMany(CabRoute::class, 'drop_city_id');
    }
}
