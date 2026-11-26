<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('receiving_transactions', function (Blueprint $table) {
            $table->enum('status', ['Pending', 'Partially Allocated', 'Allocated', 'Processed'])
                ->default('Pending')
                ->change();
        });

        DB::table('receiving_transactions')
            ->where('status', 'Pending')
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('fund_allocation')
                    ->whereColumn('fund_allocation.receiving_transaction_id', 'receiving_transactions.id');
            })
            ->orderBy('id')
            ->chunkById(100, function ($transactions): void {
                foreach ($transactions as $transaction) {
                    $allocatedCents = 0;
                    foreach (DB::table('fund_allocation')
                        ->where('receiving_transaction_id', $transaction->id)
                        ->cursor() as $allocation) {
                        $allocatedCents += $this->toCents($allocation->total_given_amount);
                    }

                    DB::table('receiving_transactions')->where('id', $transaction->id)->update([
                        'status' => $allocatedCents >= $this->toCents($transaction->total_amount)
                            ? 'Allocated'
                            : 'Partially Allocated',
                    ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('receiving_transactions')->whereIn('status', ['Partially Allocated', 'Allocated'])->exists()) {
            throw new RuntimeException('Cannot remove allocation statuses while transactions use them.');
        }

        Schema::table('receiving_transactions', function (Blueprint $table) {
            $table->enum('status', ['Pending', 'Processed'])->default('Pending')->change();
        });
    }

    private function toCents(int|float|string $amount): int
    {
        $amount = is_float($amount) ? number_format($amount, 2, '.', '') : (string) $amount;
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');

        return (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
    }
};
