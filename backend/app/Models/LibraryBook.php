<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;

class LibraryBook extends Model
{
    use BelongsToSchool;

    protected $fillable = ['school_id', 'title', 'author', 'isbn', 'category', 'total_copies', 'available_copies'];
}
