<?php

namespace App\Models;

use App\Concerns\HasOfficialName;
use Database\Factories\MunicipalityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['allocation_level_id', 'province_id', 'municipality_name', 'mayor_name', 'official_last_name', 'official_first_name', 'official_middle_initial', 'official_suffix', 'bank_branch_id'])]
class Municipality extends Model
{
    public $timestamps = false;

    protected function legacyOfficialNameColumn(): string
    {
        return 'mayor_name';
    }

    /** @use HasFactory<MunicipalityFactory> */
    use HasFactory;

    use HasOfficialName;

    public function allocationLevel(): BelongsTo
    {
        return $this->belongsTo(AllocationLevel::class);
    }

    /** @return BelongsTo<Province, $this> */
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function barangays(): HasMany
    {
        return $this->hasMany(Barangay::class);
    }

    public function bankBranch(): BelongsTo
    {
        return $this->belongsTo(BankBranch::class);
    }
}
