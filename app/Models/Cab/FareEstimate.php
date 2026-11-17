<?php

namespace App\Models\Cab;

use App\Models\Model;
use App\Services\Cab\RupeeFormatter;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FareEstimate extends Model
{
    use HasFactory;

    protected $table = 'cab_fare_estimates';

    protected $guarded = [];

    protected $casts = [
        'amount' => 'integer',
    ];

    public function route(): BelongsTo
    {
        return $this->belongsTo(CabRoute::class, 'cab_route_id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    protected function amountFormatted(): Attribute
    {
        return Attribute::get(fn (): string => RupeeFormatter::format((int) $this->amount));
    }
}
