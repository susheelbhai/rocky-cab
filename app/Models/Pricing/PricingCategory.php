<?php

namespace App\Models\Pricing;

use App\Models\Model;
use Database\Factories\Pricing\PricingCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PricingCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'created_by',
        'title',
        'slug',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'integer',
    ];

    protected static function newFactory()
    {
        return PricingCategoryFactory::new();
    }

    public function subCategories(): HasMany
    {
        return $this->hasMany(PricingSubCategory::class)->orderBy('sort_order')->orderBy('id');
    }
}
