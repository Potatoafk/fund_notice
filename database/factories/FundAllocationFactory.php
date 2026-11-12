<?php

namespace Database\Factories;

use App\Models\FundAllocation;
use App\Models\FundTransaction;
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
            'fund_transaction_id' => FundTransaction::factory(),
            'allocation_level' => 'province',
            'province_id' => null,
            'municipality_id' => null,
            'barangay_id' => null,
        ];
    }
}
