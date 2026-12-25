<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionDocument extends Model
{
    protected $fillable = ['admission_application_id', 'document_type', 'file_path'];
}
