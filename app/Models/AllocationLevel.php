<?php

namespace App\Models;

use Database\Factories\AllocationLevelFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class AllocationLevel extends Model
{
    public $timestamps = false;

    /** @use HasFactory<AllocationLevelFactory> */
    use HasFactory;

    public function provinces(): HasMany
    {
        return $this->hasMany(Province::class);
    }

    public function municipalities(): HasMany
    {
        return $this->hasMany(Municipality::class);
    }

    public function barangays(): HasMany
    {
        return $this->hasMany(Barangay::class);
    }
}
