<?php

namespace Database\Factories;

use App\Models\AllocationLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AllocationLevel>
 */
class AllocationLevelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['Province', 'Municipality', 'Barangay']),
        ];
    }
}
