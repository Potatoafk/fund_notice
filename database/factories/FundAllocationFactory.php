<?php

namespace Database\Factories;

use App\Models\AllocationLevel;
use App\Models\Bank;
use App\Models\FundAllocation;
use App\Models\ReceivingTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FundAllocation>
 */
class FundAllocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'receiving_transaction_id' => ReceivingTransaction::factory(),
            'allocation_level_id' => AllocationLevel::factory(),
            'bank_id' => Bank::factory(),
            'total_given_amount' => fake()->randomFloat(2, 1, 1000000),
        ];
    }
}
