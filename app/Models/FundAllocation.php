<?php

namespace App\Models;

use Database\Factories\FundAllocationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['fund_transaction_id', 'saro', 'bank_id', 'nca_id', 'allocation_level', 'province_id', 'municipality_id', 'barangay_id', 'amount'])]
class FundAllocation extends Model
{
    /** @use HasFactory<FundAllocationFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function fundTransaction(): BelongsTo
    {
        return $this->belongsTo(FundTransaction::class);
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function nca(): BelongsTo
    {
        return $this->belongsTo(Nca::class);
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(Barangay::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(FundAllocationProject::class);
    }
}
