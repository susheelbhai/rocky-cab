<?php

namespace Database\Factories\Common;

use App\Models\Common\State;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<State>
 */
class StateFactory extends Factory
{
    protected $model = State::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->state(),
            'gst_state_code' => fake()->numerify('##'),
            'gst_state_short_name' => strtoupper(fake()->lexify('??')),
        ];
    }
}
