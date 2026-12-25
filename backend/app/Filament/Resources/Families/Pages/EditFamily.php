<?php

namespace App\Filament\Resources\Families\Pages;

use App\Filament\Resources\Families\FamilyResource;
use App\Models\Student;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditFamily extends EditRecord
{
    protected static string $resource = FamilyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $meta = $this->record->metadata ?? [];
        $user = $this->record->user;

        $studentsList = $this->record->students->map(fn (Student $s): array => [
            'id' => $s->id,
            'first_name' => $s->first_name,
            'last_name' => $s->last_name,
            'dob' => $s->dob?->format('Y-m-d'),
            'gender' => $s->gender,
            'admission_number' => $s->admission_number,
            'roll_number' => $s->roll_number,
            'blood_group' => $s->blood_group,
            'academic_year_id' => $s->academic_year_id,
            'standard_id' => $s->standard_id,
            'division_id' => $s->division_id,
            'status' => $s->status,
            'use_family_address' => $s->address === $this->record->address,
            'address' => $s->address,
        ])->toArray();

        $parents = $meta['parents'] ?? [];
        if (empty($parents) && $user) {
            $parts = explode(' ', $user->name, 2);
            $parents = [[
                'relationship' => 'Father',
                'first_name' => $parts[0] ?? $user->name,
                'last_name' => $parts[1] ?? '',
                'email' => $user->email,
                'cell_phone' => $user->phone,
                'occupation' => $this->record->occupation,
                'use_family_address' => true,
            ]];
        }

        return array_merge($data, $meta, [
            'family_name' => $this->record->family_name ?? ($user?->name ?? ''),
            'parents' => $parents,
            'students_list' => $studentsList,
        ]);
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $parents = $data['parents'] ?? [];
        $primary = $parents[0] ?? [];

        $fullName = trim(($primary['first_name'] ?? '') . ' ' . ($primary['last_name'] ?? ''));
        if ($record->user && $fullName !== '') {
            $record->user->update([
                'name' => $fullName,
                'phone' => $primary['cell_phone'] ?? $record->user->phone,
            ]);
        }

        $addressParts = array_filter([
            $data['street_address'] ?? null,
            $data['apartment_unit'] ?? null,
            $data['city'] ?? null,
            $data['state'] ?? null,
            $data['zip_code'] ?? null,
            $data['country'] ?? null,
        ]);
        $formattedAddress = implode(', ', $addressParts);

        $record->update([
            'family_name' => $data['family_name'] ?? $record->family_name,
            'occupation' => $primary['occupation'] ?? $record->occupation,
            'emergency_contact' => $data['emergency_contacts'][0]['cell_phone'] ?? $record->emergency_contact,
            'address' => $formattedAddress ?: $record->address,
            'metadata' => [
                'family_nickname' => $data['family_nickname'] ?? null,
                'account_number' => $data['account_number'] ?? null,
                'home_phone' => $data['home_phone'] ?? null,
                'account_status' => $data['account_status'] ?? 'active',
                'account_type' => $data['account_type'] ?? 'regular',
                'primary_language' => $data['primary_language'] ?? 'english',
                'waive_processing_fees' => (bool) ($data['waive_processing_fees'] ?? false),
                'street_address' => $data['street_address'] ?? null,
                'apartment_unit' => $data['apartment_unit'] ?? null,
                'city' => $data['city'] ?? null,
                'state' => $data['state'] ?? null,
                'zip_code' => $data['zip_code'] ?? null,
                'country' => $data['country'] ?? 'India',
                'parents' => $parents,
                'relatives' => $data['relatives'] ?? [],
                'emergency_contacts' => $data['emergency_contacts'] ?? [],
                'paper_statement' => (bool) ($data['paper_statement'] ?? false),
                'auto_pay' => (bool) ($data['auto_pay'] ?? false),
                'statement_send_to' => $data['statement_send_to'] ?? 'follow_school',
                'statement_deliver_by' => $data['statement_deliver_by'] ?? 'follow_school',
                'statement_language' => $data['statement_language'] ?? 'follow_school',
                'statement_email_target' => $data['statement_email_target'] ?? 'main_email',
                'statement_note' => $data['statement_note'] ?? null,
                'billing_same_as_mailing' => (bool) ($data['billing_same_as_mailing'] ?? true),
                'billing_address' => $data['billing_address'] ?? null,
            ],
        ]);

        foreach ($data['students_list'] ?? [] as $idx => $stu) {
            if (empty($stu['first_name']) || empty($stu['last_name'])) {
                continue;
            }
            if (! empty($stu['id'])) {
                Student::where('id', $stu['id'])->update([
                    'academic_year_id' => $stu['academic_year_id'],
                    'standard_id' => $stu['standard_id'],
                    'division_id' => $stu['division_id'],
                    'roll_number' => $stu['roll_number'] ?? null,
                    'first_name' => $stu['first_name'],
                    'last_name' => $stu['last_name'],
                    'dob' => $stu['dob'] ?? null,
                    'gender' => $stu['gender'] ?? 'male',
                    'blood_group' => $stu['blood_group'] ?? null,
                    'status' => $stu['status'] ?? 'active',
                    'address' => ! empty($stu['use_family_address']) ? ($formattedAddress ?: $record->address) : ($stu['address'] ?? null),
                ]);
            } else {
                $adm = $stu['admission_number'] ?: ('STU-' . date('Y') . '-' . $record->id . '-' . ($idx + 1));
                $student = Student::create([
                    'school_id' => $record->school_id,
                    'academic_year_id' => $stu['academic_year_id'],
                    'standard_id' => $stu['standard_id'],
                    'division_id' => $stu['division_id'],
                    'admission_number' => $adm,
                    'roll_number' => $stu['roll_number'] ?? null,
                    'first_name' => $stu['first_name'],
                    'last_name' => $stu['last_name'],
                    'dob' => $stu['dob'] ?? null,
                    'gender' => $stu['gender'] ?? 'male',
                    'blood_group' => $stu['blood_group'] ?? null,
                    'emergency_contact' => $record->emergency_contact,
                    'address' => ! empty($stu['use_family_address']) ? ($formattedAddress ?: $record->address) : ($stu['address'] ?? null),
                    'admission_date' => now()->toDateString(),
                    'status' => $stu['status'] ?? 'active',
                ]);
                $record->students()->syncWithoutDetaching([
                    $student->id => ['relationship' => $primary['relationship'] ?? 'Parent', 'is_primary' => true],
                ]);
            }
        }

        return $record;
    }
}
