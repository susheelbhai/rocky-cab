<?php

namespace App\Models\Pricing;

use App\Models\Model;
use Database\Factories\Pricing\PricingOrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

class PricingOrder extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'pricing_plan_id',
        'plan_title',
        'sub_category_title',
        'category_title',
        'price',
        'price_suffix',
        'name',
        'email',
        'phone',
        'company',
        'address',
        'city',
        'state',
        'pin_code',
        'notes',
        'status',
    ];

    protected $casts = [
        'pricing_plan_id' => 'integer',
        'price' => 'decimal:2',
    ];

    protected static function newFactory()
    {
        return PricingOrderFactory::new();
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PricingPlan::class, 'pricing_plan_id');
    }

    /**
     * Route notifications for the mail channel to the customer's email.
     */
    public function routeNotificationForMail(): ?string
    {
        return $this->email;
    }
}
