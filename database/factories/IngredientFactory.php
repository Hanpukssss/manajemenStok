<?php

namespace Database\Factories;

use App\Models\Ingredient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ingredient>
 */
class IngredientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'unit' => fake()->randomElement(['kg', 'liter', 'pcs', 'gram']),
            'current_stock' => fake()->randomFloat(2, 5, 50),
            'minimum_stock' => fake()->randomFloat(2, 1, 5),
            'unit_cost' => fake()->numberBetween(1000, 50000),
        ];
    }
}
