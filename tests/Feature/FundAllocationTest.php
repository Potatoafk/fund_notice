<?php

use App\Models\AllocationLevel;
use App\Models\Bank;
use App\Models\FundAllocation;
use App\Models\ReceivingTransaction;
use App\Models\Release;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

test('allocations link a transaction, bank and allocation level and retain the amount', function () {
    $transaction = ReceivingTransaction::factory()->create();
    $bank = Bank::factory()->create();
    $level = AllocationLevel::factory()->create(['name' => 'Municipality']);

    $allocation = FundAllocation::factory()->create([
        'receiving_transaction_id' => $transaction->id,
        'allocation_level_id' => $level->id,
        'bank_id' => $bank->id,
        'total_given_amount' => '12345.67',
    ]);

    expect($allocation->fresh()->total_given_amount)->toBe('12345.67')
        ->and($allocation->receivingTransaction->id)->toBe($transaction->id)
        ->and($allocation->bank->id)->toBe($bank->id)
        ->and($allocation->allocationLevel->id)->toBe($level->id)
        ->and($transaction->allocations()->count())->toBe(1);
});

test('an allocation may contain places of different levels', function () {
    $allocation = FundAllocation::factory()->create(['allocation_level_id' => null]);

    expect($allocation->fresh()->allocation_level_id)->toBeNull();
});

test('allocations cannot reference nonexistent records', function (string $foreignKey) {
    $allocation = FundAllocation::factory()->create();

    expect(fn () => $allocation->update([$foreignKey => 999999]))
        ->toThrow(QueryException::class);
})->with(['receiving_transaction_id', 'bank_id', 'allocation_level_id']);

test('direct releases cannot have place-based allocations', function (string $releaseName) {
    $release = Release::factory()->create(['release_name' => $releaseName]);
    $transaction = ReceivingTransaction::factory()->create(['release_id' => $release->id]);
    $allocation = FundAllocation::factory()->create();

    expect(fn () => FundAllocation::factory()->create(['receiving_transaction_id' => $transaction->id]))
        ->toThrow(ValidationException::class)
        ->and(fn () => $allocation->update(['receiving_transaction_id' => $transaction->id]))
        ->toThrow(ValidationException::class);
})->with(['NTA', 'PGF', 'SSNT']);

test('a transaction with allocations cannot be deleted', function () {
    $allocation = FundAllocation::factory()->create();
    $transaction = $allocation->receivingTransaction;

    $this->actingAs(User::factory()->create())
        ->from(route('receiving-transactions.index'))
        ->delete(route('receiving-transactions.destroy', $transaction))
        ->assertRedirect(route('receiving-transactions.index'))
        ->assertSessionHasErrors('transaction');

    $this->assertDatabaseHas('receiving_transactions', ['id' => $transaction->id]);
    expect(fn () => $transaction->delete())->toThrow(QueryException::class);
});
