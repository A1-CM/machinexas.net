<?php

namespace Database\Factories;

use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'created_by' => null,
            'slug' => fake()->unique()->slug(),
            'title' => fake()->sentence(4),
            'topic' => fake()->word(),
            'summary' => fake()->sentence(),
            'content' => fake()->paragraphs(2, true),
            'read_minutes' => 2,
            'is_published' => true,
        ];
    }
}
