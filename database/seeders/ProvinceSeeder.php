<?php

namespace Database\Seeders;

use App\Models\AllocationLevel;
use App\Models\Province;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $provinceLevel = AllocationLevel::firstOrCreate(['name' => 'Province']);

        $provinces = [
            'Biliran' => ['Rogelio', 'J.', 'Espina'],
            'Eastern Samar' => ['Ralph Vincent', 'M.', 'Evardone'],
            'Leyte' => ['Carlos Jericho', 'L.', 'Petilla'],
            'Northern Samar' => ['Harris Christopher', 'M.', 'Ongchuan'],
            'Southern Leyte' => ['Damian', 'G.', 'Mercado'],
            'Samar' => ['Sharee Ann', 'T.', 'Tan'],
        ];

        foreach ($provinces as $provinceName => [$firstName, $middleInitial, $lastName]) {
            Province::firstOrCreate(
                ['province_name' => $provinceName],
                [
                    'allocation_level_id' => $provinceLevel->id,
                    'governor_name' => implode(' ', [$firstName, $middleInitial, $lastName]),
                    'official_first_name' => $firstName,
                    'official_middle_initial' => $middleInitial,
                    'official_last_name' => $lastName,
                ],
            );
        }
    }
}
