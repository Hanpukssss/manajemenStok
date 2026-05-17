<?php

namespace Database\Factories;

use App\Models\Ingredient;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = fake()->randomFloat(2, 1, 5);
        $unitCost = fake()->numberBetween(1000, 50000);

        return [
            'ingredient_id' => Ingredient::factory(),
            'movement_date' => fake()->date(),
            'type' => fake()->randomElement([StockMovement::TYPE_IN, StockMovement::TYPE_OUT]),
            'quantity' => $quantity,
            'unit_cost' => $unitCost,
            'total_cost' => (int) round($quantity * $unitCost),
            'note' => fake()->optional()->sentence(),
        ];
    }
}
