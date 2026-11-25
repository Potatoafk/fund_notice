<?php

namespace App\Models;

use Database\Factories\AllocationProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['allotted_place_id', 'name', 'amount'])]
class AllocationProject extends Model
{
    /** @use HasFactory<AllocationProjectFactory> */
    use HasFactory;

    public $timestamps = false;

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    public function allottedPlace(): BelongsTo
    {
        return $this->belongsTo(AllottedPlace::class);
    }
}
