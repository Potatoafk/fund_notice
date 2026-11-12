<?php

namespace Database\Factories;

use App\Models\FundAllocation;
use App\Models\FundAllocationProject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FundAllocationProject>
 */
class FundAllocationProjectFactory extends Factory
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
            'name' => fake()->sentence(4),
            'amount' => fake()->randomFloat(2, 1000, 100000),
        ];
    }
}
