<?php

namespace Database\Factories;

use App\Models\FinancialEntry;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FinancialEntry>
 */
class FinancialEntryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => 'expense',
            'category' => 'Food & groceries',
            'description' => fake()->words(3, true),
            'amount' => fake()->randomFloat(2, 1, 500),
            'occurred_on' => now()->toDateString(),
        ];
    }
}
