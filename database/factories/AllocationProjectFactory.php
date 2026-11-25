<?php

namespace Database\Factories;

use App\Models\AllocationProject;
use App\Models\AllottedPlace;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AllocationProject>
 */
class AllocationProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'allotted_place_id' => AllottedPlace::factory(),
            'name' => fake()->words(3, true),
            'amount' => '100.00',
        ];
    }
}
