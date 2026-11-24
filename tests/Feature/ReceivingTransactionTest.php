<?php

use App\Models\Bank;
use App\Models\FundNumber;
use App\Models\ReceivingTransaction;
use App\Models\Release;
use App\Models\ReleaseType;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a receiving transaction belongs to its fund release type and bank', function () {
    $fundNumber = FundNumber::factory()->create();
    $release = Release::factory()->create(['release_name' => 'LGSF']);
    $releaseType = ReleaseType::factory()->create([
        'release_id' => $release->id,
        'release_type' => 'FA',
    ]);
    $bank = Bank::factory()->create(['bank_name' => 'LBP']);

    $transaction = ReceivingTransaction::factory()->create([
        'fund_number_id' => $fundNumber->id,
        'release_id' => $release->id,
        'release_type_id' => $releaseType->id,
        'total_amount' => 125000.50,
        'bank_id' => $bank->id,
        'transaction_date' => '2026-11-24',
        'status' => 'Pending',
    ]);

    expect($transaction->fundNumber->fund_number)->toBe($fundNumber->fund_number);
    expect($transaction->release->release_name)->toBe('LGSF');
    expect($transaction->releaseType->release_type)->toBe('FA');
    expect($transaction->bank->bank_name)->toBe('LBP');
    expect($transaction->status)->toBe('Pending');
});
