<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class PostsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'blog_title'=>fake()->sentence(2),
            'author'=>fake()->name(),
            'short_description'=>fake()->text(),
            'content'=>fake()->paragraph(50),
            'images'=>fake()->randomElement(['placeholder-2.jpg','placeholder.png'])
        ];
    }
}
