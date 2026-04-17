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

            'video_url' => 'https://player.vimeo.com/video/123456',

            'duration' => rand(300, 1200),

            'order' => rand(1, 20),

            'is_published' => true,

            'learnings' => $this->faker->paragraph(),

        ];
    }
}
