<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Course;
use App\Models\Instructor;
use App\Models\Level;
use App\Support\SampleVideoUrls;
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

            'category_id' => Category::factory(),

            'level_id' => Level::factory(),

            'instructor_id' => Instructor::factory(),

            'title' => $this->faker->sentence(),

            'slug' => $this->faker->unique()->slug(),

            'description' => $this->faker->paragraph(),

            'thumbnail' => null,

            'cover_image' => null,

            'promo_video_url' => SampleVideoUrls::random(),

            'rating' => rand(3, 5),

            'target_audience' => $this->faker->sentence(),

            'is_featured' => false,

            'is_published' => true,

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

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
