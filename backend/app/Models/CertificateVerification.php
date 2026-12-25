<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateVerification extends Model
{
    protected $fillable = ['certificate_id', 'verified_at', 'ip_address'];

    protected function casts(): array
    {
        return ['verified_at' => 'datetime'];
    }
}
