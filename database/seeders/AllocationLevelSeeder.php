<?php

namespace Database\Seeders;

use App\Models\AllocationLevel;
use Illuminate\Database\Seeder;

class AllocationLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Province', 'Municipality', 'Barangay'] as $name) {
            AllocationLevel::updateOrCreate(['name' => $name]);
        }
    }
}
