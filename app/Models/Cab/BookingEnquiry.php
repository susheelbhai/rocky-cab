<?php

namespace App\Models\Cab;

use App\Enums\Cab\EnquiryStatus;
use App\Enums\Cab\TripType;
use App\Models\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingEnquiry extends Model
{
    use HasFactory;

    protected $table = 'cab_booking_enquiries';

    protected $guarded = [];

    protected $casts = [
        'travel_date' => 'date',
    ];

    public function pickupCity(): BelongsTo
    {
        return $this->belongsTo(CabCity::class, 'pickup_city_id');
    }

    public function dropCity(): BelongsTo
    {
        return $this->belongsTo(CabCity::class, 'drop_city_id');
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(CabRoute::class, 'cab_route_id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    protected function tripTypeLabel(): Attribute
    {
        return Attribute::get(fn (): string => TripType::tryFrom((string) $this->trip_type)?->label() ?? (string) $this->trip_type);
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => EnquiryStatus::tryFrom((string) $this->status)?->label() ?? (string) $this->status);
    }
}
