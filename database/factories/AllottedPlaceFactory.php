<?php

namespace Database\Factories;

use App\Models\AllottedPlace;
use App\Models\BankBranch;
use App\Models\FundAllocation;
use App\Models\Province;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AllottedPlace>
 */
class AllottedPlaceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fund_allocation_id' => FundAllocation::factory(),
            'province_id' => Province::factory(),
            'bank_branch_id' => fn (array $attributes) => BankBranch::factory()->create([
                'bank_id' => FundAllocation::findOrFail($attributes['fund_allocation_id'])->bank_id,
            ])->id,
            'amount' => '100.00',
        ];
    }
}
