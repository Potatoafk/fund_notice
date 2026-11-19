<?php

namespace Database\Factories;

use App\Models\FundNumber;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FundNumber>
 */
class FundNumberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fund_number' => fake()->unique()->numerify('## ### ###'),
        ];
    }
}
