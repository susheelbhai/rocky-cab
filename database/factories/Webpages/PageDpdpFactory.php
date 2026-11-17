<?php

namespace Database\Factories\Webpages;

use App\Models\Webpages\PageDpdp;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PageDpdp>
 */
class PageDpdpFactory extends Factory
{
    protected $model = PageDpdp::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return PageDpdp::defaults();
    }
}
