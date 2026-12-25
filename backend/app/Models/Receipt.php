<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    use BelongsToSchool;

    protected $fillable = ['school_id', 'payment_id', 'receipt_number', 'amount', 'issued_at'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'issued_at' => 'datetime'];
    }
}
