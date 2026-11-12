<?php

namespace App\Models;

use Database\Factories\FundAllocationProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['fund_allocation_id', 'name', 'amount'])]
class FundAllocationProject extends Model
{
    /** @use HasFactory<FundAllocationProjectFactory> */
    use HasFactory;

    protected $table = 'allocation_projects';

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    public function fundAllocation(): BelongsTo
    {
        return $this->belongsTo(FundAllocation::class);
    }
}
