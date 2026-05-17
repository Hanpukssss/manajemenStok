<?php

namespace Database\Factories;

use App\Models\DailyRevenue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DailyRevenue>
 */
class DailyRevenueFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'revenue_date' => fake()->unique()->date(),
            'amount' => fake()->numberBetween(100000, 2000000),
            'note' => fake()->optional()->sentence(),
        ];
    }
}
