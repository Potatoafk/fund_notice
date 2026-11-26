<?php

use App\Models\FundAllocation;
use App\Models\ReceivingTransaction;
use App\Models\Release;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

test('existing pending transactions reflect their saved allocation totals after the migration', function () {
    $originalConnection = config('database.default');
    config([
        'database.connections.allocation_migration_test' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ],
        'database.default' => 'allocation_migration_test',
    ]);

    try {
        Artisan::call('migrate', ['--database' => 'allocation_migration_test', '--no-interaction' => true]);
        $migration = require database_path('migrations/2026_11_26_020233_add_allocation_statuses_to_receiving_transactions.php');
        $migration->down();

        $release = Release::factory()->create(['release_name' => 'LGSF']);
        $partial = ReceivingTransaction::factory()->create(['release_id' => $release->id, 'status' => 'Pending', 'total_amount' => '100.00']);
        $full = ReceivingTransaction::factory()->create(['release_id' => $release->id, 'status' => 'Pending', 'total_amount' => '0.30']);
        $pending = ReceivingTransaction::factory()->create(['release_id' => $release->id, 'status' => 'Pending']);
        $processed = ReceivingTransaction::factory()->create(['release_id' => $release->id, 'status' => 'Processed']);
        FundAllocation::factory()->create(['receiving_transaction_id' => $partial->id, 'allocation_level_id' => null, 'total_given_amount' => '50.00']);
        FundAllocation::factory()->create(['receiving_transaction_id' => $full->id, 'allocation_level_id' => null, 'total_given_amount' => '0.10']);
        FundAllocation::factory()->create(['receiving_transaction_id' => $full->id, 'allocation_level_id' => null, 'total_given_amount' => '0.20']);
        FundAllocation::factory()->create(['receiving_transaction_id' => $processed->id, 'allocation_level_id' => null, 'total_given_amount' => '1.00']);

        $migration->up();

        expect($partial->fresh()->status)->toBe('Partially Allocated')
            ->and($full->fresh()->status)->toBe('Allocated')
            ->and($pending->fresh()->status)->toBe('Pending')
            ->and($processed->fresh()->status)->toBe('Processed')
            ->and(DB::table('fund_allocation')->where('receiving_transaction_id', $full->id)->count())->toBe(2)
            ->and(DB::select('PRAGMA foreign_key_check'))->toBeEmpty();

        expect(fn () => $migration->down())->toThrow(RuntimeException::class, 'Cannot remove allocation statuses');
    } finally {
        config(['database.default' => $originalConnection]);
        DB::purge('allocation_migration_test');
    }
});
