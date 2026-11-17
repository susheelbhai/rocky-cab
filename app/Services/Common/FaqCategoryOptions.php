<?php

namespace App\Services\Common;

use App\Models\Webpages\FaqCategory;

class FaqCategoryOptions
{
    /**
     * @return list<array<string, mixed>>
     */
    public function list(): array
    {
        if (! config('features.webpages', false)) {
            return [];
        }

        return app(FaqCategory::class)::query()
            ->where('is_active', 1)
            ->orderBy('title')
            ->get()
            ->map(fn ($faqCategory): array => [
                'id' => $faqCategory->id,
                'title' => $faqCategory->title,
                'is_active' => $faqCategory->is_active,
            ])
            ->all();
    }
}
