<?php

namespace App\Models;

use Database\Factories\FundNumberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['fund_number'])]
class FundNumber extends Model
{
    public $timestamps = false;

    /** @use HasFactory<FundNumberFactory> */
    use HasFactory;
}
