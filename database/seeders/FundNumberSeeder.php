<?php

namespace Database\Seeders;

use App\Models\FundNumber;
use Illuminate\Database\Seeder;

class FundNumberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fundNumbers = [
            '01 101 407',
            '01 102 252',
            '01 104 258',
            '01 101 254',
            '01 101 401',
            '01 102 254',
            '01 101 255',
        ];

        foreach ($fundNumbers as $fundNumber) {
            FundNumber::updateOrCreate(['fund_number' => $fundNumber]);
        }
    }
}
