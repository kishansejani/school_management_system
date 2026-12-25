<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use BelongsToSchool;

    protected $fillable = ['school_id', 'vehicle_number', 'driver_name', 'driver_phone', 'capacity', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
