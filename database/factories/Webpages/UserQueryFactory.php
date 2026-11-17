<?php

namespace Database\Factories\Webpages;

use App\Models\Webpages\UserQuery;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserQuery>
 */
class UserQueryFactory extends Factory
{
    protected $model = UserQuery::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'subject' => fake()->name(),
            'message' => fake()->name(),
        ];
    }
}
