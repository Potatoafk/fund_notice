<?php

namespace Database\Factories;

use App\Models\Bank;
use App\Models\Nca;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Nca>
 */
class NcaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'bank_id' => Bank::factory(),
            'batch' => fake()->bothify('BATCH-####'),
            'nca_number' => fake()->bothify('NCA-########'),
        ];
    }
}
