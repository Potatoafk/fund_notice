<?php

namespace App\Models;

use Database\Factories\BarangayFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['allocation_level_id', 'municipality_id', 'barangay_name', 'chairman_name', 'bank_branch_id'])]
class Barangay extends Model
{
    public $timestamps = false;

    /** @use HasFactory<BarangayFactory> */
    use HasFactory;

    public function allocationLevel(): BelongsTo
    {
        return $this->belongsTo(AllocationLevel::class);
    }

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    public function bankBranch(): BelongsTo
    {
        return $this->belongsTo(BankBranch::class);
    }
}
