<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookIssue extends Model
{
    use BelongsToSchool;

    protected $fillable = ['school_id', 'library_book_id', 'student_id', 'issue_date', 'due_date', 'return_date', 'fine_amount', 'status'];

    protected function casts(): array
    {
        return ['issue_date' => 'date', 'due_date' => 'date', 'return_date' => 'date', 'fine_amount' => 'decimal:2'];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(LibraryBook::class, 'library_book_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
