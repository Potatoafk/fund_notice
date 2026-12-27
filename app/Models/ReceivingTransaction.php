<?php

namespace App\Models;

use Database\Factories\ReceivingTransactionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'batch_number',
    'fund_number_id',
    'release_id',
    'release_type_id',
    'saro_number',
    'saro_date',
    'nca_number',
    'nca_date',
    'total_amount',
    'bank_id',
    'transaction_date',
    'status',
])]
class ReceivingTransaction extends Model
{
    /** @use HasFactory<ReceivingTransactionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'transaction_date' => 'date',
            'saro_date' => 'date',
            'nca_date' => 'date',
        ];
    }

    public function requiresAllocation(): bool
    {
        return ! in_array($this->release->release_name, ['NTA', 'PGF', 'SSNT'], true);
    }

    /** @return BelongsTo<FundNumber, $this> */
    public function fundNumber(): BelongsTo
    {
        return $this->belongsTo(FundNumber::class);
    }

    /** @return BelongsTo<Release, $this> */
    public function release(): BelongsTo
    {
        return $this->belongsTo(Release::class);
    }

    /** @return BelongsTo<ReleaseType, $this> */
    public function releaseType(): BelongsTo
    {
        return $this->belongsTo(ReleaseType::class);
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(FundAllocation::class);
    }
}
