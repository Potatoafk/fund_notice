<?php

use App\Models\FundNumber;
use Database\Seeders\FundNumberSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('fund number seeder creates the sample fund numbers without duplicates', function () {
    $fundNumbers = [
        '01 101 407',
        '01 102 252',
        '01 104 258',
        '01 101 254',
        '01 101 401',
        '01 102 254',
        '01 101 255',
    ];

    $this->seed(FundNumberSeeder::class);
    $this->seed(FundNumberSeeder::class);

    expect(FundNumber::query()->count())->toBe(7);
    expect(FundNumber::query()->pluck('fund_number')->all())
        ->toBe($fundNumbers);
});
