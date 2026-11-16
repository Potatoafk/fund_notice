<?php

namespace App\Models;

use Database\Factories\FundTransactionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['release_type_id', 'batch', 'fund_number', 'saro', 'amount', 'transaction_date', 'description', 'status'])]
#[Hidden([])]
class FundTransaction extends Model
{
    /** @use HasFactory<FundTransactionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
            'status' => 'string',
        ];
    }

    public function releaseType(): BelongsTo
    {
        return $this->belongsTo(ReleaseType::class);
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(FundAllocation::class);
    }
}
