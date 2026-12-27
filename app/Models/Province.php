<?php

namespace App\Models;

use App\Concerns\HasOfficialName;
use Database\Factories\ProvinceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['allocation_level_id', 'province_name', 'governor_name', 'official_last_name', 'official_first_name', 'official_middle_initial', 'official_suffix', 'bank_branch_id'])]
class Province extends Model
{
    public $timestamps = false;

    protected function legacyOfficialNameColumn(): string
    {
        return 'governor_name';
    }

    /** @use HasFactory<ProvinceFactory> */
    use HasFactory;

    use HasOfficialName;

    public function allocationLevel(): BelongsTo
    {
        return $this->belongsTo(AllocationLevel::class);
    }

    public function municipalities(): HasMany
    {
        return $this->hasMany(Municipality::class);
    }

    public function bankBranch(): BelongsTo
    {
        return $this->belongsTo(BankBranch::class);
    }
}
