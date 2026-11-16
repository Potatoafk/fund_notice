<?php

namespace App\Models;

use Database\Factories\NcaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['bank_id', 'batch', 'nca_number'])]
class Nca extends Model
{
    /** @use HasFactory<NcaFactory> */
    use HasFactory;

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function fundAllocations(): HasMany
    {
        return $this->hasMany(FundAllocation::class);
    }
}
