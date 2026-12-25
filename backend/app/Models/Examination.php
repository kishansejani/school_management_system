<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Examination extends Model
{
    use BelongsToSchool;

    protected $fillable = ['school_id', 'academic_year_id', 'name', 'exam_type', 'start_date', 'end_date', 'is_published'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date', 'is_published' => 'boolean'];
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(ExaminationSubject::class);
    }
}
