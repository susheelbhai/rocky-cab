<?php

namespace Database\Factories\Blog;

use App\Models\Blog\BlogView;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BlogView>
 */
class BlogViewFactory extends Factory
{
    protected $model = BlogView::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
        ];
    }
}
