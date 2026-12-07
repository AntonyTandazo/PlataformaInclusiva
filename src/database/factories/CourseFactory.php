<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(2),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'language_type' => fake()->randomElement(['braille', 'sign_language', 'inclusive_communication']),
            'variant' => null,
            'level' => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
            'is_published' => true,
        ];
    }

    /**
     * Indicate that the course is not published.
     */
    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
