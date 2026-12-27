<?php

namespace App\Models;

use Database\Factories\AllottedPlaceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['fund_allocation_id', 'province_id', 'municipality_id', 'barangay_id', 'bank_branch_id', 'amount'])]
class AllottedPlace extends Model
{
    /** @use HasFactory<AllottedPlaceFactory> */
    use HasFactory;

    public $timestamps = false;

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    /** @return BelongsTo<FundAllocation, $this> */
    public function fundAllocation(): BelongsTo
    {
        return $this->belongsTo(FundAllocation::class);
    }

    /** @return BelongsTo<Province, $this> */
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    /** @return BelongsTo<Municipality, $this> */
    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    /** @return BelongsTo<Barangay, $this> */
    public function barangay(): BelongsTo
    {
        return $this->belongsTo(Barangay::class);
    }

    public function bankBranch(): BelongsTo
    {
        return $this->belongsTo(BankBranch::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(AllocationProject::class);
    }
}
