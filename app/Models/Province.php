<?php

namespace App\Models;

use Database\Factories\ProvinceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['allocation_level_id', 'province_name', 'governor_name'])]
class Province extends Model
{
    public $timestamps = false;

    /** @use HasFactory<ProvinceFactory> */
    use HasFactory;

    public function allocationLevel(): BelongsTo
    {
        return $this->belongsTo(AllocationLevel::class);
    }
}
