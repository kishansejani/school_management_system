<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeeStructure extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id',
        'academic_year_id',
        'standard_id',
        'division_id',
        'fee_category_id',
        'amount',
        'due_date',
        'late_fee_per_day',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'late_fee_per_day' => 'decimal:2',
            'due_date' => 'date',
        ];
    }

    public function standard(): BelongsTo
    {
        return $this->belongsTo(Standard::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(FeeCategory::class, 'fee_category_id');
    }
}
