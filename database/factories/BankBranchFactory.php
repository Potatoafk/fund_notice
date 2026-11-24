<?php

namespace Database\Factories;

use App\Models\Bank;
use App\Models\BankBranch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BankBranch>
 */
class BankBranchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bank_id' => Bank::factory(),
            'branch_name' => fake()->unique()->streetName().' Branch',
        ];
    }
}
