<?php

namespace App\Filament\Resources\Teachers\Pages;

use App\Filament\Resources\Teachers\TeacherResource;
use App\Models\Division;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class EditTeacher extends EditRecord
{
    protected static string $resource = TeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $user = $this->record->user;
        $assignedDivisions = Division::where('class_teacher_id', $this->record->user_id)->get();

        return array_merge($data, [
            'name' => $user?->name ?? '',
            'email' => $user?->email ?? '',
            'phone' => $user?->phone ?? '',
            'standard_id' => $assignedDivisions->first()?->standard_id,
            'division_ids' => $assignedDivisions->pluck('id')->toArray(),
        ]);
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        if ($record->user) {
            $userPayload = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'is_active' => (bool) ($data['is_active'] ?? true),
            ];
            if (! empty($data['password'])) {
                $userPayload['password'] = Hash::make($data['password']);
            }
            $record->user->update($userPayload);
        }

        $record->update([
            'employee_id' => $data['employee_id'],
            'qualification' => $data['qualification'] ?? null,
            'specialization' => $data['specialization'] ?? null,
            'joining_date' => $data['joining_date'] ?? null,
            'salary_base' => $data['salary_base'] ?? 0,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        Division::where('class_teacher_id', $record->user_id)->update(['class_teacher_id' => null]);
        if (! empty($data['division_ids'])) {
            Division::whereIn('id', $data['division_ids'])->update(['class_teacher_id' => $record->user_id]);
        }

        return $record;
    }
}
