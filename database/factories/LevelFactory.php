<?php

namespace Database\Factories;

use App\Models\Level;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Level>
 */
class LevelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement([
                'Beginner',
                'Intermediate',
                'Advanced',
                'Expert',
            ]),

            'color' => $this->faker->randomElement([
                'green',
                'yellow',
                'orange',
                'red',
            ]),
        ];
    }
}
