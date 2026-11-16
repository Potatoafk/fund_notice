<?php

namespace Database\Factories;

use App\Models\FundTransaction;
use App\Models\ReleaseType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FundTransaction>
 */
class FundTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'release_type_id' => ReleaseType::factory(),
            'batch' => fake()->bothify('BATCH-####'),
            'fund_number' => fake()->numerify('FUND-#####'),
            'saro' => fake()->bothify('SARO-########'),
            'amount' => fake()->randomFloat(2, 1000, 1000000),
            'transaction_date' => fake()->date(),
            'description' => fake()->sentence(),
            'status' => 'pending',
        ];
    }
}
