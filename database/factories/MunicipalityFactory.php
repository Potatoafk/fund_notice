<?php

namespace Database\Factories;

use App\Models\AllocationLevel;
use App\Models\Municipality;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Municipality>
 */
class MunicipalityFactory extends Factory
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
            'municipality_name' => fake()->unique()->city(),
            'mayor_name' => fake()->name(),
        ];
    }
}
