<?php

namespace App\Models\Concerns;

use App\Models\School;
use App\Models\Scopes\SchoolScope;
use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToSchool
{
    protected static function bootBelongsToSchool(): void
    {
        static::addGlobalScope(new SchoolScope());

        static::creating(function ($model) {
            if (empty($model->school_id)) {
                $schoolId = app(TenantContext::class)->getSchoolId()
                    ?? auth()->user()?->school_id
                    ?? School::query()->value('id');
                if ($schoolId !== null) {
                    $model->school_id = $schoolId;
                }
            }
        });
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
