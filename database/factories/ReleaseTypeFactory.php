<?php

namespace Database\Factories;

use App\Models\ReleaseType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReleaseType>
 */
class ReleaseTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('LGSF-???'),
            'name' => fake()->words(3, true),
        ];
    }
}
