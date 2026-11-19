<?php

namespace App\Models;

use Database\Factories\ReleaseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['release_name'])]
class Release extends Model
{
    public $timestamps = false;

    /** @use HasFactory<ReleaseFactory> */
    use HasFactory;

    public function types(): HasMany
    {
        return $this->hasMany(ReleaseType::class);
    }
}
