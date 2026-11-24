<?php

namespace Database\Seeders;

use App\Models\Bank;
use App\Models\BankBranch;
use Illuminate\Database\Seeder;

class BankBranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lbp = Bank::where('bank_name', 'LBP')->firstOrFail();

        $branches = [
            'Allen',
            'Baybay',
            'Borongan',
            'Burauen',
            'Calbayog',
            'Carigara',
            'Catarman',
            'Catbalogan',
            'Guiuan',
            'Hilongos',
            'Maasin',
            'Naval',
            'Ormoc',
            'Paranas',
            'San Juan',
            'Sogod',
            'Tacloban',
            'Tacloban Zamora',
            'Tacloban-Extension',
        ];

        foreach ($branches as $branchName) {
            BankBranch::updateOrCreate([
                'bank_id' => $lbp->id,
                'branch_name' => $branchName,
            ]);
        }

        $dbp = Bank::where('bank_name', 'DBP')->firstOrFail();

        $dbpBranches = [
            'Borongan',
            'Catarman',
            'Catbalogan',
            'Dolores',
            'Maasin',
            'Ormoc',
            'Tacloban',
        ];

        foreach ($dbpBranches as $branchName) {
            BankBranch::updateOrCreate([
                'bank_id' => $dbp->id,
                'branch_name' => $branchName,
            ]);
        }

        $pvb = Bank::where('bank_name', 'PVB')->firstOrFail();

        foreach (['Catarman', 'Tacloban'] as $branchName) {
            BankBranch::updateOrCreate([
                'bank_id' => $pvb->id,
                'branch_name' => $branchName,
            ]);
        }
    }
}
