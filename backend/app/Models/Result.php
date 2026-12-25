<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Result extends Model
{
    use BelongsToSchool;

    protected $fillable = ['school_id', 'examination_id', 'student_id', 'total_marks', 'obtained_marks', 'percentage', 'grade', 'rank', 'status'];

    protected function casts(): array
    {
        return ['total_marks' => 'decimal:2', 'obtained_marks' => 'decimal:2', 'percentage' => 'decimal:2'];
    }

    public function examination(): BelongsTo
    {
        return $this->belongsTo(Examination::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
