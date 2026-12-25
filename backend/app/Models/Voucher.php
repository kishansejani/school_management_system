<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use BelongsToSchool;

    protected $fillable = ['school_id', 'voucher_number', 'type', 'date', 'total_amount', 'narration'];

    protected function casts(): array
    {
        return ['date' => 'date', 'total_amount' => 'decimal:2'];
    }
}
