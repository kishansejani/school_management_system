<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transport extends Model
{
    use BelongsToSchool;

    protected $table = 'transport';

    protected $fillable = ['school_id', 'vehicle_id', 'route_name', 'stops', 'monthly_fee', 'student_id', 'pickup_stop'];

    protected function casts(): array
    {
        return ['stops' => 'array', 'monthly_fee' => 'decimal:2'];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
