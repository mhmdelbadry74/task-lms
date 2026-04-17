<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;
use App\Models\Level;
use App\Models\Instructor;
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

            'rating' => rand(3,5),

            'target_audience' => $this->faker->sentence(),

            'is_featured' => false,

        ];
    }
}
