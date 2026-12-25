<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExaminationSubject extends Model
{
    protected $fillable = ['examination_id', 'standard_id', 'subject_id', 'exam_date', 'max_marks', 'passing_marks'];

    protected function casts(): array
    {
        return ['exam_date' => 'date', 'max_marks' => 'decimal:2', 'passing_marks' => 'decimal:2'];
    }

    public function examination(): BelongsTo
    {
        return $this->belongsTo(Examination::class);
    }

    public function standard(): BelongsTo
    {
        return $this->belongsTo(Standard::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
