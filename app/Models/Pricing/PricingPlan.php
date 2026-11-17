<?php

namespace App\Models\Pricing;

use App\Models\Model;
use Database\Factories\Pricing\PricingPlanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'pricing_sub_category_id',
        'title',
        'description',
        'old_price',
        'price',
        'price_suffix',
        'features',
        'is_popular',
        'button_text',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'pricing_sub_category_id' => 'integer',
        'old_price' => 'decimal:2',
        'price' => 'decimal:2',
        'features' => 'array',
        'is_popular' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'integer',
    ];

    protected static function newFactory()
    {
        return PricingPlanFactory::new();
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(PricingSubCategory::class, 'pricing_sub_category_id');
    }
}
