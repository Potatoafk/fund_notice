<?php

namespace App\Models;

use Database\Factories\MunicipalityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['allocation_level_id', 'municipality_name', 'mayor_name'])]
class Municipality extends Model
{
    public $timestamps = false;

    /** @use HasFactory<MunicipalityFactory> */
    use HasFactory;

    public function allocationLevel(): BelongsTo
    {
        return $this->belongsTo(AllocationLevel::class);
    }
}
