<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Show;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Show>
 */
class ShowFactory extends Factory
{
    public function definition(): array
    {
        return [
            'author_id' => Author::factory(),
            'title' => fake()->unique()->sentence(3, false),
            'subtitle' => null,
            'director' => fake()->name(),
            'genre' => fake()->randomElement(array_keys(Show::GENRES)),
            'stage' => fake()->randomElement(array_keys(Show::STAGES)),
            'duration' => fake()->numberBetween(60, 200),
            'ticket_price' => fake()->randomFloat(2, 8, 40),
            'is_on_program' => true,
            'premiere_at' => fake()->dateTimeBetween('-2 years', '+6 months')->format('Y-m-d'),
        ];
    }
}
