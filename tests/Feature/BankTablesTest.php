<?php

use App\Models\Bank;
use App\Models\BankBranch;
use Database\Seeders\BankBranchSeeder;
use Database\Seeders\BankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a bank can have many branches', function () {
    $bank = Bank::factory()->create(['bank_name' => 'Test Bank']);

    BankBranch::factory()->create([
        'bank_id' => $bank->id,
        'branch_name' => 'Main Branch',
    ]);
    BankBranch::factory()->create([
        'bank_id' => $bank->id,
        'branch_name' => 'Cebu Branch',
    ]);

    expect($bank->branches)->toHaveCount(2);
    expect($bank->branches->first()->bank->bank_name)->toBe('Test Bank');
});

test('bank seeder creates LBP DBP and PVB', function () {
    $this->seed(BankSeeder::class);
    $this->seed(BankSeeder::class);

    expect(Bank::query()->pluck('bank_name')->all())
        ->toEqualCanonicalizing(['LBP', 'DBP', 'PVB']);
    expect(Bank::query()->count())->toBe(3);
});

test('lbp seeder creates all listed branches', function () {
    $this->seed([
        BankSeeder::class,
        BankBranchSeeder::class,
    ]);
    $this->seed(BankBranchSeeder::class);

    $lbp = Bank::where('bank_name', 'LBP')->firstOrFail();

    expect($lbp->branches()->count())->toBe(19);
    expect($lbp->branches()->where('branch_name', 'Tacloban-Extension')->exists())
        ->toBeTrue();
});

test('dbp seeder creates all listed branches', function () {
    $this->seed([
        BankSeeder::class,
        BankBranchSeeder::class,
    ]);

    $dbp = Bank::where('bank_name', 'DBP')->firstOrFail();

    expect($dbp->branches()->count())->toBe(7);
    expect($dbp->branches()->where('branch_name', 'Dolores')->exists())
        ->toBeTrue();
});

test('pvb seeder creates all listed branches', function () {
    $this->seed([
        BankSeeder::class,
        BankBranchSeeder::class,
    ]);

    $pvb = Bank::where('bank_name', 'PVB')->firstOrFail();

    expect($pvb->branches()->count())->toBe(2);
    expect($pvb->branches()->where('branch_name', 'Tacloban')->exists())
        ->toBeTrue();
});
