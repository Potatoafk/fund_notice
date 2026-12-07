<?php

namespace Database\Seeders;

use App\Models\Admin;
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
        Admin::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Treasury Admin',
                'password' => 'password',
            ],
        );

        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Treasury User',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );

        $this->call(FundNumberSeeder::class);
        $this->call([
            ReleaseSeeder::class,
            ReleaseTypeSeeder::class,
            AllocationLevelSeeder::class,
            ProvinceSeeder::class,
            MunicipalitySeeder::class,
            BankSeeder::class,
            BankBranchSeeder::class,
            LocationDirectorySeeder::class,
        ]);
    }
}
