<?php

namespace App\Filament\Resources\Teachers\Pages;

use App\Enums\UserRole;
use App\Filament\Resources\Teachers\TeacherResource;
use App\Models\Division;
use App\Models\School;
use App\Models\Teacher;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CreateTeacher extends CreateRecord
{
    protected static string $resource = TeacherResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $schoolId = Auth::user()?->school_id ?? School::query()->value('id');

        $user = User::firstOrCreate(
            ['email' => $data['email']],
            [
                'school_id' => $schoolId,
                'name' => $data['name'],
                'phone' => $data['phone'] ?? null,
                'role' => UserRole::Teacher->value,
                'password' => Hash::make($data['password'] ?: 'admin@123'),
                'is_active' => (bool) ($data['is_active'] ?? true),
            ]
        );

        $teacher = Teacher::create([
            'school_id' => $schoolId,
            'user_id' => $user->id,
            'employee_id' => $data['employee_id'],
            'qualification' => $data['qualification'] ?? null,
            'specialization' => $data['specialization'] ?? null,
            'joining_date' => $data['joining_date'] ?? null,
            'salary_base' => $data['salary_base'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        if (! empty($data['division_ids'])) {
            Division::whereIn('id', $data['division_ids'])->update(['class_teacher_id' => $user->id]);
        }

        return $teacher;
    }
}
