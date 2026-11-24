<?php

namespace App\Models;

use Database\Factories\BankBranchFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['bank_id', 'branch_name'])]
class BankBranch extends Model
{
    public $timestamps = false;

    /** @use HasFactory<BankBranchFactory> */
    use HasFactory;

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }
}
