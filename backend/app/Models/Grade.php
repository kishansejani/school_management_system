<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use BelongsToSchool;

    protected $fillable = ['school_id', 'name', 'min_percentage', 'max_percentage', 'grade_point'];

    protected function casts(): array
    {
        return ['min_percentage' => 'decimal:2', 'max_percentage' => 'decimal:2', 'grade_point' => 'decimal:2'];
    }
}
