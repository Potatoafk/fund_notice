<?php

namespace Database\Factories;

use App\Models\Release;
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
            'release_id' => Release::factory(),
            'release_type' => fake()->unique()->words(2, true),
        ];
    }
}
