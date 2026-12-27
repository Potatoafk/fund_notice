<?php

namespace App\Models;

use App\Concerns\HasOfficialName;
use Database\Factories\BarangayFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['allocation_level_id', 'municipality_id', 'barangay_name', 'chairman_name', 'official_last_name', 'official_first_name', 'official_middle_initial', 'official_suffix', 'bank_branch_id'])]
class Barangay extends Model
{
    public $timestamps = false;

    protected function legacyOfficialNameColumn(): string
    {
        return 'chairman_name';
    }

    /** @use HasFactory<BarangayFactory> */
    use HasFactory;

    use HasOfficialName;

    public function allocationLevel(): BelongsTo
    {
        return $this->belongsTo(AllocationLevel::class);
    }

    /** @return BelongsTo<Municipality, $this> */
    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    public function bankBranch(): BelongsTo
    {
        return $this->belongsTo(BankBranch::class);
    }
}
