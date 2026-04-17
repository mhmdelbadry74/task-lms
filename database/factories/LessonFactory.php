<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Lesson;
use App\Support\SampleVideoUrls;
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

            'course_id' => Course::factory(),

            'title' => $this->faker->sentence(),

            'slug' => $this->faker->unique()->slug(),

            'video_url' => SampleVideoUrls::random(),

            'duration' => rand(5, 45),

            'order' => rand(1, 20),

            'is_published' => true,

            'learnings' => $this->faker->paragraph(),

        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
        ]);
    }
}
