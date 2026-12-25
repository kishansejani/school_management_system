<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CircularTarget extends Model
{
    protected $fillable = [
        'circular_id',
        'target_type',
        'target_id',
    ];

    public function circular(): BelongsTo
    {
        return $this->belongsTo(Circular::class);
    }
}
