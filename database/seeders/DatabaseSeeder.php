<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Bank;
use App\Models\ReleaseType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $releaseTypes = [
            ['code' => 'LGSF-FA', 'name' => 'LGSF - Financial Assistance'],
            ['code' => 'LGSF-GGGP', 'name' => 'LGSF - Green, Green, Green Program'],
            ['code' => 'LGSF-SAFPB', 'name' => 'LGSF - Support to Agriculture and Fisheries Projects'],
            ['code' => 'LGSF-FCF', 'name' => 'LGSF - Financial Assistance to Cities and Families'],
            ['code' => 'LGSF-GEF', 'name' => 'LGSF - General Enhancement Fund'],
            ['code' => 'LGSF-SBDB NTF-ELCAC', 'name' => 'LGSF - Support to Barangay Development Program NTF-ELCAC'],
            ['code' => 'PGF', 'name' => 'Payapa at Masaganang Pamayanan Fund'],
            ['code' => 'SSNT', 'name' => 'Special Shares of National Tax'],
            ['code' => 'NTA', 'name' => 'National Tax Allotment'],
        ];

        foreach ($releaseTypes as $releaseType) {
            ReleaseType::query()->updateOrCreate(
                ['code' => $releaseType['code']],
                ['name' => $releaseType['name']],
            );
        }

        foreach (['PVB', 'LBP', 'DBP'] as $bankName) {
            Bank::query()->updateOrCreate(['name' => $bankName]);
        }

        Admin::factory()->create([
            'name' => 'Treasury Admin',
            'email' => 'admin@example.com',
        ]);

        User::factory()->create([
            'name' => 'Treasury User',
            'email' => 'user@example.com',
        ]);
    }
}
