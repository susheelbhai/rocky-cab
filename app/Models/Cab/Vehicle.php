<?php

namespace App\Models\Cab;

use App\Enums\Cab\VehicleCategory;
use App\Models\BaseModels\BaseExternalMediaModel;
use App\Services\Cab\RupeeFormatter;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends BaseExternalMediaModel
{
    use HasFactory;

    protected $table = 'cab_vehicles';

    protected $guarded = [];

    protected $casts = [
        'seats' => 'integer',
        'luggage_capacity' => 'integer',
        'has_ac' => 'boolean',
        'rate_per_km' => 'integer',
        'features' => 'array',
        'inclusions' => 'array',
        'exclusions' => 'array',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
        $this->addMediaCollection('gallery');
    }

    public function fareEstimates(): HasMany
    {
        return $this->hasMany(FareEstimate::class, 'vehicle_id');
    }

    public function bookingEnquiries(): HasMany
    {
        return $this->hasMany(BookingEnquiry::class, 'vehicle_id');
    }

    protected function displayImg(): Attribute
    {
        return Attribute::get(fn (): string => $this->getMediaUrl('image'));
    }

    /**
     * @return array<int, string>
     */
    protected function galleryImages(): Attribute
    {
        return Attribute::get(fn (): array => $this->getMedia('gallery')
            ->map(fn ($media): string => $media->getUrl())
            ->values()
            ->all());
    }

    protected function ratePerKmFormatted(): Attribute
    {
        return Attribute::get(fn (): string => RupeeFormatter::format((int) $this->rate_per_km).' / km');
    }

    protected function categoryLabel(): Attribute
    {
        return Attribute::get(function (): string {
            $category = VehicleCategory::tryFrom((string) $this->category);

            return $category?->label() ?? ucwords(str_replace('_', ' ', (string) $this->category));
        });
    }
}
