<?php

namespace Database\Factories;

use App\Models\AllocationLevel;
use App\Models\Province;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Province>
 */
class ProvinceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'allocation_level_id' => AllocationLevel::factory(),
            'province_name' => fake()->unique()->state(),
            'governor_name' => fake()->name(),
        ];
    }
}
