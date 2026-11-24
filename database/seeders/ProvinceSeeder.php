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
            'Biliran' => 'Rogelio Espina',
            'Eastern Samar' => 'Ralph Vincent Evardone',
            'Leyte' => 'Carlos Jericho Petilla',
            'Northern Samar' => 'Harris Christopher Ongchuan',
            'Southern Leyte' => 'Damian Mercado',
            'Samar' => 'Sharee Ann Tan',
        ];

        foreach ($provinces as $provinceName => $governorName) {
            Province::updateOrCreate(
                ['province_name' => $provinceName],
                [
                    'allocation_level_id' => $provinceLevel->id,
                    'governor_name' => $governorName,
                ],
            );
        }
    }
}
