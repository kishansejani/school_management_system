<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class ImportJob extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id',
        'user_id',
        'type',
        'file_path',
        'status',
        'total_rows',
        'imported_rows',
        'failed_rows',
        'errors',
    ];

    protected function casts(): array
    {
        return ['errors' => 'array'];
    }
}
