<?php

namespace App\Models\Cab;

use App\Models\Model;
use App\Services\Cab\RupeeFormatter;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CabRoute extends Model
{
    use HasFactory;

    protected $table = 'cab_routes';

    protected $guarded = [];

    protected $casts = [
        'distance_km' => 'integer',
        'duration_minutes' => 'integer',
        'starting_fare' => 'integer',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function pickupCity(): BelongsTo
    {
        return $this->belongsTo(CabCity::class, 'pickup_city_id');
    }

    public function dropCity(): BelongsTo
    {
        return $this->belongsTo(CabCity::class, 'drop_city_id');
    }

    public function fareEstimates(): HasMany
    {
        return $this->hasMany(FareEstimate::class, 'cab_route_id');
    }

    protected function title(): Attribute
    {
        return Attribute::get(fn (): string => $this->pickupCity?->name.' to '.$this->dropCity?->name);
    }

    protected function distanceLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->distance_km.' km');
    }

    protected function durationLabel(): Attribute
    {
        return Attribute::get(function (): string {
            $hours = intdiv($this->duration_minutes, 60);
            $minutes = $this->duration_minutes % 60;

            return match (true) {
                $hours > 0 && $minutes > 0 => "{$hours} h {$minutes} min",
                $hours > 0 => "{$hours} h",
                default => "{$minutes} min",
            };
        });
    }

    protected function startingFareFormatted(): Attribute
    {
        return Attribute::get(fn (): string => RupeeFormatter::format((int) $this->starting_fare));
    }

    protected function seoTitle(): Attribute
    {
        return Attribute::get(fn (): string => $this->title.' Cab Service | Rocky Cab');
    }
}
