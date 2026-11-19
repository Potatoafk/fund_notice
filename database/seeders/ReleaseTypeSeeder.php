<?php

namespace Database\Seeders;

use App\Models\Release;
use App\Models\ReleaseType;
use Illuminate\Database\Seeder;

class ReleaseTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lgsf = Release::where('release_name', 'LGSF')->firstOrFail();

        foreach (['FA', 'GGGP', 'SAFPB', 'FCF', 'GEF', 'SBDB', 'NDRRF'] as $releaseType) {
            ReleaseType::updateOrCreate([
                'release_id' => $lgsf->id,
                'release_type' => $releaseType,
            ]);
        }
    }
}
