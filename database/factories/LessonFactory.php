<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'position' => 1,
            'title' => fake()->sentence(4),
            'content' => fake()->paragraph(),
            'minutes' => fake()->numberBetween(3, 12),
        ];
    }
}
