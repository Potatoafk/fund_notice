<?php

namespace Database\Seeders;

use App\Models\Bank;
use Illuminate\Database\Seeder;

class BankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['LBP', 'DBP', 'PVB'] as $bankName) {
            Bank::updateOrCreate(['bank_name' => $bankName]);
        }
    }
}
