<?php

namespace Database\Seeders;

use App\Models\Release;
use Illuminate\Database\Seeder;

class ReleaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['LGSF', 'PGF', 'SSNT', 'NTA', 'PCMB'] as $releaseName) {
            Release::updateOrCreate(['release_name' => $releaseName]);
        }
    }
}
