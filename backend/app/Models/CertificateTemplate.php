<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class CertificateTemplate extends Model
{
    use BelongsToSchool;

    protected $fillable = ['school_id', 'type', 'name', 'template_body'];
}
