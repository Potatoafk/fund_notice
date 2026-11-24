<?php

namespace Database\Factories;

use App\Models\Bank;
use App\Models\FundNumber;
use App\Models\ReceivingTransaction;
use App\Models\Release;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReceivingTransaction>
 */
class ReceivingTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'batch_number' => fake()->bothify('BATCH-####'),
            'fund_number_id' => FundNumber::factory(),
            'release_id' => Release::factory(),
            'release_type_id' => null,
            'saro_number' => 'SARO-'.fake()->numerify('####-####'),
            'nca_number' => 'NCA-'.fake()->numerify('####-####'),
            'total_amount' => fake()->randomFloat(2, 1000, 1000000),
            'bank_id' => Bank::factory(),
            'transaction_date' => fake()->date(),
            'status' => fake()->randomElement(['Pending', 'Processed']),
        ];
    }
}
