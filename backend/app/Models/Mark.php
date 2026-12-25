<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mark extends Model
{
    use BelongsToSchool;

    protected $fillable = ['school_id', 'examination_subject_id', 'student_id', 'marks_obtained', 'is_absent', 'entered_by'];

    protected function casts(): array
    {
        return ['marks_obtained' => 'decimal:2', 'is_absent' => 'boolean'];
    }

    public function examinationSubject(): BelongsTo
    {
        return $this->belongsTo(ExaminationSubject::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
