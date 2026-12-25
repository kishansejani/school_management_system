<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    use BelongsToSchool;

    protected $table = 'notifications';

    protected $fillable = ['school_id', 'user_id', 'channel', 'title', 'body', 'data', 'read_at', 'status'];

    protected function casts(): array
    {
        return ['data' => 'array', 'read_at' => 'datetime'];
    }
}
