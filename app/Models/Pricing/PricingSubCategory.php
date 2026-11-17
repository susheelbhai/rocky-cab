<?php

namespace App\Models\Pricing;

use App\Models\Model;
use Database\Factories\Pricing\PricingSubCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PricingSubCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'pricing_category_id',
        'title',
        'slug',
        'short_description',
        'is_default',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'pricing_category_id' => 'integer',
        'is_default' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'integer',
    ];

    protected static function newFactory()
    {
        return PricingSubCategoryFactory::new();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PricingCategory::class, 'pricing_category_id');
    }

    public function plans(): HasMany
    {
        return $this->hasMany(PricingPlan::class)->orderBy('sort_order')->orderBy('id');
    }
}
