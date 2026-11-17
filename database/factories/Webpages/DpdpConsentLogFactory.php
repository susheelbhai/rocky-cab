<?php

namespace Database\Factories\Webpages;

use App\Models\Webpages\DpdpConsentLog;
use App\Models\Webpages\PageDpdp;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<DpdpConsentLog>
 */
class DpdpConsentLogFactory extends Factory
{
    protected $model = DpdpConsentLog::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $purposes = [];
        foreach (PageDpdp::defaultPurposes() as $purpose) {
            $purposes[$purpose['key']] = (bool) $purpose['required'];
        }

        return [
            'purposes' => $purposes,
            'ip_hash' => hash('sha256', '127.0.0.1'),
            'user_agent' => Str::limit(fake()->userAgent(), 512, ''),
        ];
    }
}
