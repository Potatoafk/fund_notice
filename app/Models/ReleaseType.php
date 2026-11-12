<?php

namespace App\Models;

use Database\Factories\ReleaseTypeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name'])]
class ReleaseType extends Model
{
    /** @use HasFactory<ReleaseTypeFactory> */
    use HasFactory;

    public function fundTransactions(): HasMany
    {
        return $this->hasMany(FundTransaction::class);
    }
}
