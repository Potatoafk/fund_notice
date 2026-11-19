<?php

namespace App\Models;

use Database\Factories\ReleaseTypeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['release_id', 'release_type'])]
class ReleaseType extends Model
{
    public $timestamps = false;

    /** @use HasFactory<ReleaseTypeFactory> */
    use HasFactory;

    public function release(): BelongsTo
    {
        return $this->belongsTo(Release::class);
    }
}
