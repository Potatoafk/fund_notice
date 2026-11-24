<?php

namespace App\Models;

use Database\Factories\BankFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['bank_name'])]
class Bank extends Model
{
    public $timestamps = false;

    /** @use HasFactory<BankFactory> */
    use HasFactory;

    public function branches(): HasMany
    {
        return $this->hasMany(BankBranch::class);
    }
}
