<?php

namespace Database\Factories;

use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Author>
 */
class AuthorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'birth_year' => fake()->numberBetween(1500, 1990),
            'nationality' => fake()->country(),
            'bio' => fake()->paragraph(),
            'is_active' => true,
        ];
    }
}
