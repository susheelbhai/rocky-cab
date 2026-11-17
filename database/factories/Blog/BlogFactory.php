<?php

namespace Database\Factories\Blog;

use App\Models\Blog\Blog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Blog>
 */
class BlogFactory extends Factory
{
    protected $model = Blog::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'slug' => $this->faker->unique()->slug(),
            'category' => $this->faker->word(),
            'author' => $this->faker->name(),
            'short_description' => $this->faker->paragraph(),
            'sort_order' => 0,
            'is_active' => 1,
        ];
    }
}
