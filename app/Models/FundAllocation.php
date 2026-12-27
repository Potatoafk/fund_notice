<?php

namespace App\Models;

use Database\Factories\FundAllocationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

#[Fillable([
    'receiving_transaction_id',
    'allocation_level_id',
    'bank_id',
    'total_given_amount',
])]
class FundAllocation extends Model
{
    /** @use HasFactory<FundAllocationFactory> */
    use HasFactory;

    protected $table = 'fund_allocation';

    public $timestamps = false;

    protected static function booted(): void
    {
        static::saving(function (FundAllocation $allocation): void {
            $transaction = ReceivingTransaction::query()
                ->with('release')
                ->find($allocation->receiving_transaction_id);

            if ($transaction && ! $transaction->requiresAllocation()) {
                throw ValidationException::withMessages([
                    'receiving_transaction_id' => 'This release does not use place-based allocations.',
                ]);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'total_given_amount' => 'decimal:2',
        ];
    }

    /** @return BelongsTo<ReceivingTransaction, $this> */
    public function receivingTransaction(): BelongsTo
    {
        return $this->belongsTo(ReceivingTransaction::class);
    }

    public function allocationLevel(): BelongsTo
    {
        return $this->belongsTo(AllocationLevel::class);
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function places(): HasMany
    {
        return $this->hasMany(AllottedPlace::class);
    }
}
