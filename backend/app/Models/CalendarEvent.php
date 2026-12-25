<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class CalendarEvent extends Model
{
    use BelongsToSchool;

    protected $fillable = [
        'school_id',
        'title',
        'event_type',
        'start_datetime',
        'end_datetime',
        'description',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'start_datetime' => 'datetime',
            'end_datetime' => 'datetime',
            'is_published' => 'boolean',
        ];
    }
}
